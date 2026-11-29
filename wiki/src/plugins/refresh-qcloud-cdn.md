# Refresh QCloud-CDN

plugin can automatically send a cache refresh request through the Tencent Cloud API when a user updates their role information.

##

There is no configuration page for configuring
this plugin.All configurations are completed in the `.env` file.There are the following three configuration items:

- `QCLOUD_CDN_BASE_URL` - The base URL of your Tencent Cloud CDN, which ** cannot ** end with a slash.
- `QCLOUD_CDN_SECRET_ID` - The SecretID of your Tencent Cloud account.
- `QCLOUD_CDN_SECRET_KEY` - The SecretKey of your Tencent Cloud account.
