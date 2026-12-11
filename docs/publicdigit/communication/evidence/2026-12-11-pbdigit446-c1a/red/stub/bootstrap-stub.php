<?php
// loads the stub BEFORE the autoloader, so the worktree's real scan is never loaded
require '<scratch>/red/stub/CommunicationDependencyScan.php';
require '<c1a-worktree>/vendor/autoload.php';
