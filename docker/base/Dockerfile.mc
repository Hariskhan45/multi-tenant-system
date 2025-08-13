FROM minio/mc:latest

COPY ./create-buckets.sh /createbuckets.sh

RUN chmod +x /createbuckets.sh

ENTRYPOINT ["/bin/sh", "-c", "/createbuckets.sh"]
