# Simple Blog PHP

Simple Blog PHP by ProfiAnts is a blog script that you can integrate into any page of your website.

Each version lives in its own folder:

- `SimpleBlogPHP_v3.2`
- `SimpleBlogPHP_v4.0`

## Installing the script

1. Unzip and upload all files to a folder on your website. For example, if the folder is named `SCRIPTFOLDER`, the URL to the script will be `http://www.YOURDOMAIN.com/SCRIPTFOLDER/`, where `www.YOURDOMAIN.com` is the domain name of your website.
2. Open `http://www.YOURDOMAIN.com/SCRIPTFOLDER/installation.php`. The installation wizard asks you to complete a form with:
   1. Database connection details (MySQL server name, database username and password, database name).
   2. Server path, full URL and script directory name. These are filled in automatically, so you only need to check that they are correct.
   3. Admin username and password.

   Then click **Install Script**. The wizard creates the database tables in the given database and saves all the details from the form into the `allinfo.php` file in the script folder.
3. Delete the `installation.php` file.
4. Log in at `http://www.YOURDOMAIN.com/SCRIPTFOLDER/admin.php`.

## Putting the script on your web page

1. Go to the **Put on WebPage** page and choose one of the two ways (codes) to put the script on your website.
2. Copy the code, go to your page and paste it between the `<body>` and `</body>` tags.

   If you choose the second option (PHP include), also put this line at the very top of the PHP page (first line of code):

   ```php
   <?php session_start(); ?>
   ```

## Changing the admin username or password, or the database connection

All admin login details (username and password) and database connection details are stored in the `$CONFIG` array in the `allinfo.php` file on your website.

To change the admin username or password later:

1. Download `allinfo.php` from the installed script folder on your website and open it.
2. Find the two variables below, change the username and/or password, and save:

   ```php
   $CONFIG["admin_user"] = 'username';
   $CONFIG["admin_pass"] = 'password';
   ```
3. Upload the modified `allinfo.php` to the script folder on your website.

## Support

If you have any problems with the installation, contact us at info@simplephpscripts.com.
