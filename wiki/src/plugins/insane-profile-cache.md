** If you are not sure what this is, please do not enable this plugin without careful consideration. **

---

This plugin will generate a static file cache of all player profiles (i.e., the contents of `player_name.json`) in the `storage/insane-profile-cache` directory. You can directly set the root of the `* .json` request to the cache directory, allowing the web server to handle static files, which can effectively reduce the server load.The file cache will also be updated when players update their Profiles (e.g., changing skins, preferred models, etc.).

For unknown reasons, the load on the demo site has always been extremely high (200+ QPS is the norm). Coupled with Laravel's inherent inefficiency, this has resulted in an agonizingly slow response time for the entire site (it's safe to say that if high concurrency hits the PHP layer, it's game over).However, this is just a demo site, and I don't have the money to use a CDN (dear friend, please use the only designated email address). So, I came up with this workaround. Good kids, please don't use it.

Please open the terminal in the skin site directory and run the following command:

```sh
php artisan profile:cache
```

If you need to clear the cache, please run:

```sh
php artisan profile:clean
```
