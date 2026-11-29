# Purge Azure Global CDN

This plugin can automatically send a cache refresh request via the Azure REST API when a user updates their role information.

## Configuration

This plugin has no configuration page.
All configurations are completed in the `.env` file.There are the following 7 configuration items:

- `AZURE_AD_TENANT_ID` - The directory (tenant) ID of the application in Azure Active Directory ;
- `AZURE_AD_CLIENT_ID` - Application (client) ID of the application in Azure Active Directory ;
- `AZURE_AD_CLIENT_SECRET` - The client secret of the application in Azure Active Directory;
- `AZURE_SUBSCRIPTION_ID` - Azure subscription ID;
- `AZURE_RESOURCE_GROUP` - The name of the resource group in which the CDN domain name group resides;
- `AZURE_CDN_PROFILE` - Name of the CDN domain group profile;
- `AZURE_CDN_ENDPOINT` - CDN endpoint name.

## Note:

Before using this plugin, please make sure that the queue driver is properly configured.
