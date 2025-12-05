# Dockerfile multi-étapes - API Python Flask

# Étape 1: Builder
FROM python:3.11-slim as builder

WORKDIR /app
COPY requirements.txt .
RUN pip install --no-cache-dir --user -r requirements.txt


# Étape 2: Runtime
FROM python:3.11-slim

WORKDIR /app

RUN useradd -m -u 1000 appuser

COPY --from=builder /root/.local /home/appuser/.local
COPY app.py .

ENV PATH=/home/appuser/.local/bin:$PATH \
    DB_HOST=db \
    DB_PORT=3306 \
    DB_USER=api_user \
    DB_PASSWORD=api_password \
    DB_NAME=api_db \
    HTTP_HOST=0.0.0.0 \
    HTTP_PORT=5000

USER appuser

EXPOSE 5000

CMD ["python", "app.py"]
