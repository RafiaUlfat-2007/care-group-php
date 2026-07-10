<?php
// The main login.php already authenticates all three roles (Patient,
// Doctor, Admin) against the unified `doctors` table. To avoid having
// two separate, divergent login implementations, this simply forwards
// here with the Doctor tab pre-selected.
header('Location: ../login.php?role=doctor');
exit();
