FROM ghcr.io/osgeo/gdal:alpine-normal-latest

WORKDIR /app

COPY worker.py /app/worker.py

EXPOSE 8000

CMD ["python3", "/app/worker.py"]