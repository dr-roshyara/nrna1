<?php
// O-1 RED for O-T7/O-T7b: the Step 0 scaffold copies are loaded BEFORE the autoloader; the worktree files are untouched.
require '<scratch>/scaffold/OrganisationNowAnswer.php';
require '<scratch>/scaffold/OrganisationCalendarQuery.php';
require '<o1-worktree>/tests/bootstrap-membership-pg.php';
