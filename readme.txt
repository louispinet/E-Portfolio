=====================================================================
 E-Portfolio - How to run the project on a brand new computer
=====================================================================

This project is a Symfony 8.1 web application (PHP >= 8.4, Twig,
AssetMapper, Bootstrap). The steps below assume NOTHING is installed.
Commands are written for Windows (PowerShell); Linux/macOS notes are
given where they differ.


---------------------------------------------------------------------
 1. Install Git
---------------------------------------------------------------------
Windows : download and install https://git-scm.com/download/win
          (keep the default options).
macOS   : xcode-select --install
Linux   : sudo apt install git

Check:
    git --version


---------------------------------------------------------------------
 2. Install PHP 8.4 or newer
---------------------------------------------------------------------
Windows:
  a. Download the "VS17 x64 Thread Safe" ZIP of PHP 8.4+ from
     https://windows.php.net/download/
  b. Extract it to C:\php
  c. Add C:\php to the PATH:
     Start menu > "Edit the system environment variables" >
     Environment Variables > Path > Edit > New > C:\php > OK
  d. In C:\php, copy "php.ini-development" and rename the copy
     "php.ini".
  e. Open php.ini and remove the ";" at the start of these lines:
        extension_dir = "ext"
        extension=curl
        extension=fileinfo
        extension=intl
        extension=mbstring
        extension=openssl
        extension=pdo_pgsql
        extension=pdo_sqlite
        extension=zip
  f. Close and reopen your terminal.

macOS   : brew install php
Linux   : sudo apt install php8.4-cli php8.4-xml php8.4-intl \
              php8.4-mbstring php8.4-curl php8.4-zip php8.4-pgsql

Check (must show 8.4 or higher):
    php -v


---------------------------------------------------------------------
 3. Install Composer (PHP dependency manager)
---------------------------------------------------------------------
Windows : download and run https://getcomposer.org/Composer-Setup.exe
          (it will find C:\php\php.exe automatically).
macOS/Linux : follow https://getcomposer.org/download/

Check:
    composer --version


---------------------------------------------------------------------
 4. Install the Symfony CLI (local web server)
---------------------------------------------------------------------
Windows (PowerShell), using Scoop:
    Set-ExecutionPolicy RemoteSigned -Scope CurrentUser
    irm get.scoop.sh | iex
    scoop install symfony-cli

macOS   : brew install symfony-cli/tap/symfony-cli
Linux   : see https://symfony.com/download

Check everything is OK for Symfony:
    symfony check:requirements


---------------------------------------------------------------------
 5. Get the project
---------------------------------------------------------------------
    git clone https://github.com/louispinet/E-Portfolio.git
    cd E-Portfolio


---------------------------------------------------------------------
 6. Install the project dependencies
---------------------------------------------------------------------
    composer install

This downloads everything into "vendor/", clears the cache and
downloads the JavaScript packages (Stimulus, Turbo) into
"assets/vendor/" automatically.

If the JavaScript packages are missing for any reason, run:
    php bin/console importmap:install


---------------------------------------------------------------------
 7. (Optional) Local configuration
---------------------------------------------------------------------
The ".env" file contains the default settings and is enough to run
the site. If you need to change something for your machine only,
create a ".env.local" file (it is not committed) and put your values
in it, for example:

    APP_SECRET=put_a_random_string_here

Note: a PostgreSQL database is configured (DATABASE_URL in .env) but
the site does not use it yet (no entities / migrations). You do NOT
need to install a database to display the pages.
If a database is needed later, either install Docker Desktop and run
    docker compose up -d
or install PostgreSQL 16 and set DATABASE_URL in .env.local, then:
    php bin/console doctrine:database:create
    php bin/console doctrine:migrations:migrate


---------------------------------------------------------------------
 8. Start the server
---------------------------------------------------------------------
    symfony serve -d

Then open the URL it shows in a browser (usually
https://127.0.0.1:8000).

Optional: to get HTTPS without browser warnings, run once:
    symfony server:ca:install

Useful commands:
    symfony server:log      -> see the server logs
    symfony server:stop     -> stop the server
    php bin/console debug:router   -> list all the pages/routes

Without the Symfony CLI, you can use PHP's built-in server instead:
    php -S 127.0.0.1:8000 -t public
and open http://127.0.0.1:8000


---------------------------------------------------------------------
 9. Updating PHP (if it is already installed)
---------------------------------------------------------------------
Check the current version first:
    php -v
The project needs PHP 8.4 or newer.

Windows (PHP installed by hand in C:\php):
  a. Stop the server:
        symfony server:stop
  b. Rename the old folder to keep a backup:
        Rename-Item C:\php C:\php-old
  c. Download the new "VS17 x64 Thread Safe" ZIP from
     https://windows.php.net/download/ and extract it to C:\php
  d. Settings (php.ini):
     - Same major version (e.g. 8.4.x -> 8.4.y): copy the old file
           Copy-Item C:\php-old\php.ini C:\php\php.ini
     - New major version (e.g. 8.4 -> 8.5): copy php.ini-development
       to php.ini and enable the extensions again (step 2e).
  e. Close and reopen the terminal, then check:
        php -v
        symfony check:requirements
  f. In the project folder, reinstall the dependencies:
        composer install
        php bin/console cache:clear
  g. When everything works, delete C:\php-old.

Using a package manager:
    Scoop (Windows) : scoop update php
    macOS           : brew upgrade php
    Linux           : sudo apt update && sudo apt upgrade php8.4-cli
                      (for a new major version, install the new
                      php8.x-* packages, then choose it with
                      sudo update-alternatives --config php)

Also keep Composer up to date:
    composer self-update


---------------------------------------------------------------------
 10. Troubleshooting
---------------------------------------------------------------------
- "php" / "composer" / "symfony" is not recognized:
    close and reopen the terminal (PATH was changed), and check
    step 2c.
- Composer error about a missing extension (ext-xxx):
    enable "extension=xxx" in php.ini (step 2e).
- Page with no style / no JavaScript:
    php bin/console importmap:install
    php bin/console cache:clear
- Any other error: read var/log/dev.log or open the Symfony
    profiler at /_profiler in the browser.
