** Note: This plugin only supports COS v5. If you are using an older version of COS, please contact Tencent Cloud Customer Service to upgrade your version. **

Please add and fill in the following entries in the `.env` configuration file of the skin site:

```
COS_APP_ID=
COS_SECRET_ID=
COS_SECRET_KEY=
COS_TIMEOUT=60
COS_CONNECT_TIMEOUT=60
COS_BUCKET=
COS_REGION=ap-shanghai
COS_CDN=
COS_READ_FROM_CDN=true
COS_SCHEME=https
```

For the available regions to enter for `COS_REGION`, please refer to [here](https://github.com/freyo/flysystem-qcloud-cos-v5#region).
The CDN address`COS_CDN`must start with` http(s)://`.
