#!/bin/sh

/usr/bin/mc config host rm local
/usr/bin/mc config host add --quiet --api s3v4 local http://${MINIO_HOST}:${MINIO_PORT} ${MINIO_ROOT_USER} ${MINIO_ROOT_PASSWORD}
for BUCKET in $(echo $MINIO_BUCKET_NAMES | tr ',' ' '); do
  /usr/bin/mc mb --quiet local/${BUCKET}
  /usr/bin/mc policy set download local/${BUCKET}
done
exit 0
