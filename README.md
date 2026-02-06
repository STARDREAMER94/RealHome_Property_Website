# RealHome_Property_Website

ABOUT THIS PROJECT:
This is a Static website I designed in 2024 while I was teaching myself to code in HTML/CSS and PHP. Withnthe CSS/HTML, It is inspired by a website I came across on the internet, I forgot the name currently but will add it as soon as I remember, the PHP is entirely self taught practice.

HOW TO RUN THIS WEBSITE:
I used an app called XAMPP to run the file on my local computer XAMPP is a popular local server environment for running PHP.

From Microsoft Edge, I used the below guide to run the RealHome PHP folder file through XAMPP:

1. Install XAMPP

    Download XAMPP from https://www.apachefriends.org.
    Install it on your computer (default location is usually C:\xampp on Windows or /Applications/XAMPP on macOS).


2. Start Apache Server

    Open the XAMPP Control Panel.
    Click Start next to Apache and MySQL.
    Make sure the status turns green.


3. Place Your PHP File in the htdocs Folder

    Navigate to your XAMPP installation folder.
    Open the htdocs directory (e.g., "C:\xampp\htdocs").
    Download the RealHome folder from my Github Repo to your local computer.
    Copy/Cut your downloaded RealHome folder into the htdocs directory.

    Example path on your local Repo:
    C:\xampp\htdocs\RealHome\index.php


4. Access RealHome PHP Files in the Browser

    Open your web browser.
    Type in the URL:http://localhost/RealHome/index.php

    or if the files in RealHome are copied directly in htdocs:http://localhost/index.php




5. Troubleshooting

    Port in use error: If Apache won’t start, another program (like Skype) may be using port 80 or 443. Change Apache’s port in httpd.conf or stop the conflicting program.
    PHP errors: Check C:\xampp\php\php.ini for settings, and enable display_errors = On for debugging.
    Database connection issues: Ensure MySQL is running and credentials match.


    Quick Test:
    Create a file named test.php in htdocs with:
    Php<?php
    phpinfo();
    ?>

    Then visit:
    http://localhost/test.php


HOW TO KNOW IF IT WORKS?
    If you see the PHP info page or any page you open first, your setup works.

    I recommend you open index.php first.


ANY FEEDBACK IS GREATLY APPRECIATED! I WANT TO LEARN AS MUCH AS I CAN.


