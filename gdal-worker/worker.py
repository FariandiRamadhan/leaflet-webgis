
import json
import os
import re
import subprocess
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path

DATA_DIR = Path("/data").resolve()
INPUT_DIR = (DATA_DIR / "input").resolve()
OUTPUT_DIR = (DATA_DIR / "output").resolve()

INPUT_DIR.mkdir(parents=True, exist_ok=True)
OUTPUT_DIR.mkdir(parents=True, exist_ok=True)


def resolve_file(directory, filename):
    # Hanya izinkan nama file, bukan path bebas.
    if not isinstance(filename, str) or Path(filename).name != filename:
        raise ValueError("Nama file tidak valid")

    path = (directory / filename).resolve()

    if path.parent != directory:
        raise ValueError("Path file tidak diizinkan")

    return path


def execute(command):
    result = subprocess.run(
        command,
        capture_output=True,
        text=True,
        timeout=3600,
        check=False
    )

    if result.returncode != 0:
        raise RuntimeError(result.stderr[-4000:])

    return result.stdout


class GDALHandler(BaseHTTPRequestHandler):

    def send_json(self, status, data):
        body = json.dumps(data).encode()

        self.send_response(status)
        self.send_header("Content-Type", "application/json")
        self.send_header("Content-Length", str(len(body)))
        self.end_headers()
        self.wfile.write(body)

    def do_GET(self):
        if self.path == "/health":
            return self.send_json(200, {
                "status": "ok",
                "service": "gdal-worker"
            })

        self.send_json(404, {"error": "Endpoint not found"})

    def do_POST(self):
        if self.path != "/jobs":
            return self.send_json(404, {
                "error": "Endpoint not found"
            })

        try:
            length = int(self.headers.get("Content-Length", 0))

            if length <= 0 or length > 16384:
                raise ValueError("Ukuran request tidak valid")

            payload = json.loads(self.rfile.read(length))

            operation = payload.get("operation")
            input_name = payload.get("input")

            input_file = resolve_file(INPUT_DIR, input_name)

            if not input_file.is_file():
                raise ValueError("Input file tidak ditemukan")

            if operation == "info":
                output = execute([
                    "gdalinfo",
                    "-json",
                    str(input_file)
                ])

                return self.send_json(200, {
                    "status": "success",
                    "operation": operation,
                    "result": json.loads(output)
                })

            output_name = payload.get("output")
            output_file = resolve_file(OUTPUT_DIR, output_name)

            if operation == "warp":
                target_crs = payload.get("target_crs")

                if not isinstance(target_crs, str) or not target_crs.startswith("EPSG:"):
                    raise ValueError("target_crs harus berupa EPSG")

                command = [
                    "gdalwarp",
                    "-t_srs", target_crs,
                    str(input_file),
                    str(output_file)
                ]

            elif operation == "translate":
                command = [
                    "gdal_translate",
                    str(input_file),
                    str(output_file)
                ]

            elif operation == "vector-convert":
                command = [
                    "ogr2ogr",
                    "-f", "GPKG",
                    str(output_file),
                    str(input_file)
                ]

            elif operation == "tiles":
                output_file.mkdir(parents=True, exist_ok=True)

                zoom = payload.get("zoom", "0-14")

                if not isinstance(zoom, str) or not re.fullmatch(r"\d+-\d+", zoom):
                    raise ValueError("Format zoom tidak valid")

                command = [
                    "gdal2tiles",
                    "--xyz",
                    "-p", "mercator",
                    "-z", zoom,
                    "-w", "none",
                    str(input_file),
                    str(output_file)
                ]

            else:
                raise ValueError("Operasi tidak didukung")

            execute(command)

            return self.send_json(200, {
                "status": "success",
                "operation": operation,
                "input": input_name,
                "output": output_name
            })

        except ValueError as error:
            return self.send_json(400, {
                "status": "error",
                "message": str(error)
            })

        except subprocess.TimeoutExpired:
            return self.send_json(504, {
                "status": "error",
                "message": "Proses GDAL melewati batas waktu"
            })

        except Exception as error:
            return self.send_json(500, {
                "status": "error",
                "message": str(error)
            })


if __name__ == "__main__":
    server = ThreadingHTTPServer(("0.0.0.0", 8000), GDALHandler)
    print("GDAL Worker running on port 8000")
    server.serve_forever()
