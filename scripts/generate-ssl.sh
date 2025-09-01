#!/bin/bash
# mkdir -p ./ssl/cloud
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout ./ssl/cloud/server.key -out ./ssl/cloud/server.crt \
    -subj "/CN=supla-server" -addext "subjectAltName=DNS:supla-server,DNS:localhost,IP:127.0.0.1"
chmod 600 ./ssl/cloud/server.key