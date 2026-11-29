# Refresh ALI-CDN

plugin can automatically send a cache refresh request via the Alibaba Cloud API when a user updates their role information.

##

There is no configuration page for configuring
this plugin.All configurations are completed in the `.env` file.There are the following 3 configuration items:

- `ALICDN_SITE_BASE_URL` - The base URL of your Alibaba Cloud CDN, which ** cannot ** end with a slash.
- `ALICDN_ACCESSKEY_ID` - The AccessKeyId of your Alibaba Cloud account.
- `ALICDN_ACCESSKEY_SECRET` - The AccessKeySecret for your Alibaba Cloud account.

** If you are using a sub-account, please pay attention to RAM authentication. **
