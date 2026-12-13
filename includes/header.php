<?php require_once __DIR__.'/bootstrap.php'; $pageTitle=$pageTitle ?? 'GivingBridge'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=e($pageTitle)?> | GivingBridge</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header><a class="brand" href="index.php">GivingBridge</a><nav>
<?php if(user()): ?><a href="dashboard.php">Dashboard</a><?php if(user()['role']==='admin'): ?><a href="approvals.php">Approvals</a><?php endif; ?><a href="campaigns.php">Campaigns</a><?php if(in_array(user()['role'],['admin','treasurer'],true)): ?><a href="donors.php">Donors</a><?php endif; ?><a href="donations.php">Donations</a><a href="profile.php">Profile</a><form method="post" action="logout.php" class="inline"><input type="hidden" name="csrf" value="<?=e(token())?>"><button class="navbtn">Logout</button></form>
<?php else: ?><a href="login.php">Login</a><a href="signup.php">Sign up</a><?php endif; ?></nav></header><main class="container">
<?php if($m=take_flash()): ?><div class="notice"><?=e($m)?></div><?php endif; ?>
