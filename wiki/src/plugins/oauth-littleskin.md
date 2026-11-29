# Logging in with LittleSkin

When you want to use LittleSkin to log in to SkinStation, you can use this plugin to allow existing users to do so.

## How to Use

This plugin does not have a configuration page. All configurations are done by modifying `.env` .

1. Create an OAuth 2 app at `https://littlesk.in/user/oauth/manage`
2. Add three configuration items: `LITTLESKIN_KEY`, `LITTLESKIN_SECRET`, and `LITTLESKIN_REDIRECT_URI`
3. Enter the `Client ID`, `Client Secret`, and `Callback URL` into `LITTLESKIN_KEY`, `LITTLESKIN_SECRET`, and `LITTLESKIN_REDIRECT_URI` respectively .

## Example

```
LITTLESKIN_KEY=1
LITTLESKIN_SECRET=khGoXUMPZvhT8qNQi3PECK8BDokyfNne
LITTLESKIN_REDIRECT_URI=https://skin.bs-community.dev/auth/login/littleskin/callback
```
