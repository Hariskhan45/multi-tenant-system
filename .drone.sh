#!/bin/bash
set -e

export TAG="${IMAGETAG}"

mkdir -p $HOME/.ssh
echo "$SSH_KEY" > $HOME/.ssh/ed25519
chmod 600 $HOME/.ssh/ed25519
ssh-keyscan bitbucket.org > /$HOME/.ssh/known_hosts
cat <<EOT >> $HOME/.ssh/config
    Host bitbucket.org
    HostName bitbucket.org
    User git
    IdentityFile ~/.ssh/ed25519
EOT

if git clone git@bitbucket.org:creativeadvtech/eschool-helm-charts.git charts; then
    cd charts
    git checkout master && git branch --set-upstream-to=origin master
else
    echo "couldn't clone $PORJECT helm charts"
    exit 1
fi

yq e -i '(.image.tag) = strenv(TAG)' registration-admin/values-${ENV}.yaml

helm secrets lint -f registration-admin/values-${ENV}.yaml -f secrets://registration-admin/secrets-${ENV}.enc.yaml registration-admin/

checkout() {
    git add --all && \
    git commit -m "registration-admin image tag updated to $TAG" &&  \
    git push -u origin HEAD:master
}

if (checkout; [ $? -eq 0 ]) ; then
    echo "**SUCCESS** ${SERVICE} service will be deployed soon"
    argocd login --username $ARGOCD_USERNAME --password $ARGOCD_PASSWORD argocd.creativeadvtech.ml
    argocd app get --grpc-web ${PROJECT}-${ENV}-${SERVICE} --hard-refresh
    argocd app wait --grpc-web ${PROJECT}-${ENV}-${SERVICE}
else
    echo "**WARNING** nothing has changed, exit"
fi
