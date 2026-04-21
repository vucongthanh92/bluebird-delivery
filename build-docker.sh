docker build --build-arg SERVICE_TYPE=http -t bluebird-delivery .
docker build --build-arg SERVICE_TYPE=socket -t bluebird-delivery-socket .
