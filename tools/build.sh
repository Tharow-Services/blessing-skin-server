#/bin/bash

yarn build

cp ./resources/assets/src/images/bg.webp ./public/app
cp ./resources/assets/src/images/favicon.ico ./public/app
echo DONE
exit 0
