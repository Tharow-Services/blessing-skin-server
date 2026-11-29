# Genuine Verification (Microsoft)

Provides verification and linking for users with genuine accounts.

## How to Use

Some configurations of this plugin are done by modifying `.env` .

1. Create an app at `https://aka.ms/aad`
2. Add three configuration items: `MICROSOFT_KEY`, `MICROSOFT_SECRET`, and `MICROSOFT_REDIRECT_URI`
3. Enter `Client ID`, `Client Secret`, and `Callback URL` into `MICROSOFT_KEY`, `MICROSOFT_SECRET`, and `MICROSOFT_REDIRECT_URI`, respectively .

## Example

```
MICROSOFT_KEY=9fce0559-44b4-4c95-a144-d3ccf50ea62b
MICROSOFT_SECRET=secret@123
MICROSOFT_REDIRECT_URI=https://skin.bs-community.dev/mojang/callback
```
