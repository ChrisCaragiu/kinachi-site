<?php

session_start();

session_destroy();

header("Location:lindex_login.html");

exit;