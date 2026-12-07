# Upgrading Simple Blog PHP from 3.x to 4.1

This guide is for customers who already run version **3.x** and want to update **in place**, keeping their posts, comments, categories, settings and admin login.

Version 4.1 adds:

- SMTP support for notification emails (PHPMailer), configurable from the admin panel.
- An empty `index.html` in every folder, so bots and visitors can no longer browse the script's directory structure on servers with directory listing enabled.
- Various PHP 7.4+ / 8 compatibility fixes and an improved RSS feed.

## Requirements

- **PHP 7.4 or newer** (3.x worked with PHP 5.6). Check your PHP version with your hosting provider before you start.
- MySQL access (phpMyAdmin or similar) to run one SQL statement.

## Before you start: back up

1. **Database**: export all `*_posts`, `*_categories`, `*_comments` and `*_options` tables (phpMyAdmin → Export).
2. **Files**: download the whole script folder from your website.

The files you must keep are listed below. Do not skip the backup.

## Files you must NOT overwrite

| Path | Why |
| --- | --- |
| `allinfo.php` | Holds your database connection details, URL and admin login. Overwriting it logs you out of your own blog and breaks the database connection. |
| `upload/` | Images of your posts. |
| `userfiles/` | Files uploaded through the editor. |
| `styles/style.css` and `styles/css_front_end.php` | Only if you changed the design by hand. Compare them with the 4.1 versions and merge your changes. |

## Upgrade steps

1. Unzip version 4.1 on your computer.
2. **Delete `installation.php` from the 4.1 files** (you do not need to run the installer, and it should not be on a live site).
3. **Delete `allinfo.php` from the 4.1 files** so that your own file is not overwritten.
4. Upload all remaining 4.1 files to your script folder on the website and choose **overwrite** when asked. This includes the new `phpmailer/` folder.
5. Open `configs.php` on the website. Make sure `$sql_prefix` has the **same value as in your backup** of the old `configs.php` (the default is `blog3`). If your old file had a different prefix, set it back.
6. Run this SQL in phpMyAdmin on your blog database. Replace `PREFIX` with your table prefix (the value of `$sql_prefix`, for example `blog3`):

   ```sql
   ALTER TABLE `PREFIX_options`
     ADD `smtp_auth`   varchar(20),
     ADD `smtp_server` varchar(250),
     ADD `smtp_port`   varchar(20),
     ADD `smtp_email`  varchar(250),
     ADD `smtp_pass`   varchar(250),
     ADD `smtp_secure` varchar(250);

   UPDATE `PREFIX_options`
     SET `smtp_auth` = 'no', `smtp_port` = '587', `smtp_secure` = 'tls';
   ```

   If you run the `ALTER TABLE` twice you will get a "Duplicate column name" error. That means the columns are already there and you can continue.

## Check that everything works

1. Open `admin.php` and log in with your existing username and password.
2. Check that your posts and comments are listed.
3. Open **Options** and save once. A "saved" message without SQL errors means the migration worked. By default SMTP is off (`no`), so emails are sent with the standard PHP `mail()` function like before. Turn SMTP on and fill in your server details only if you need it.
4. Open the page of your website where the blog is shown and check that it displays correctly.
5. Open the script folder in a browser (for example `http://www.YOURDOMAIN.com/SCRIPTFOLDER/`). You should see a blank page, not a list of files.

## Optional: block directory listing at server level

The empty `index.html` files already hide folder contents. If your Apache server allows it, you can additionally add a file named `.htaccess` to the script folder with this line:

```apache
Options -Indexes
```

Some hosting providers do not allow the `Options` directive in `.htaccess`. On those servers the line causes a **500 Internal Server Error**. If that happens, delete the `.htaccess` file again.

## Something went wrong?

Restore your backup (files and database) and contact us at info@simplephpscripts.com with the PHP version and the exact error message.
