<?php
require_once __DIR__ . '/../config.php';
if (logged_in() && is_team_mgr()) go(BASE_URL.'/team/dashboard.php');
$sports = []; if ($conn) { $r=mysqli_query($conn,"SELECT id,name,icon FROM sports WHERE active=1 ORDER BY sort_order"); if($r) while($row=mysqli_fetch_assoc($r)) $sports[]=$row; }
$err=''; $ok=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $tname=trim($_POST['team_name']??''); $uname=trim($_POST['username']??''); $pass=trim($_POST['password']??'');
  $email=trim($_POST['email']??''); $sport=(int)($_POST['sport_id']??0); $city=trim($_POST['city']??''); $phone=trim($_POST['phone']??'');
  if (!$tname||!$uname||!$pass||!$email||!$sport) { $err='All required fields must be filled.'; }
  elseif (strlen($pass)<8) { $err='Password must be at least 8 characters.'; }
  else {
    $r=mysqli_query($conn,"SELECT id FROM users WHERE username='".esc($uname)."' OR email='".esc($email)."' LIMIT 1");
    if ($r && mysqli_num_rows($r)) { $err='Username or email already registered.'; }
    else {
      $ph=hash('sha256',$pass);
      mysqli_query($conn,"INSERT INTO users (username,password,full_name,email,phone,role) VALUES('".esc($uname)."','$ph','".esc($tname)." Manager','".esc($email)."','".esc($phone)."','team_manager')");
      $uid=(int)mysqli_insert_id($conn);
      $logo=upload_file('logo','logos');
      $slug=slugify($tname);
      mysqli_query($conn,"INSERT INTO teams (name,slug,sport_id,city,logo,manager_user_id,email,phone,status) VALUES('".esc($tname)."','".esc($slug)."',$sport,'".esc($city)."','".esc($logo?:'')."',$uid,'".esc($email)."','".esc($phone)."','pending')");
      log_act('Team Register',$tname,'team');
      $ok=true;
    }
  }
}
$page_title='Register Team — RNSP';
include __DIR__.'/../includes/header.php';
?>
<style>
    .reg-bg {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
        min-height: calc(100vh - 80px); /* Adjust for header */
        padding: 60px 20px;
        position: relative;
        overflow: hidden;
    }
    .reg-bg::before {
        content: ''; position: absolute; width: 400px; height: 400px;
        background: var(--red); filter: blur(200px); opacity: 0.1;
        top: -100px; left: -100px; border-radius: 50%;
    }
    .reg-card {
        max-width: 800px; margin: 0 auto;
        padding: 40px; border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    .section-title {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.4rem; font-weight: 700; color: var(--gold);
        margin-bottom: 24px; display: flex; align-items: center; gap: 10px;
    }
    .form-icon { color: var(--faint); margin-right: 8px; }
</style>

<div class="reg-bg">
    <div class="container">
        <div style="text-align:center;margin-bottom:40px" class="animate-slide-up">
            <h1 style="font-family:'Barlow Condensed',sans-serif;font-size:3rem;font-weight:800;color:white;margin:0">REGISTER YOUR <span style="color:var(--red)">TEAM</span></h1>
            <p style="color:var(--muted);font-size:1.1rem;margin-top:10px">Join the Rwanda National Sports Platform today</p>
        </div>

        <?php if ($ok): ?>
            <div class="reg-card glass animate-fade-in" style="max-width:500px;text-align:center">
                <div style="width:80px;height:80px;background:var(--grg);color:var(--green);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px">
                    <i data-lucide="check-circle" style="width:40px;height:40px"></i>
                </div>
                <h2 style="font-family:'Barlow Condensed',sans-serif;font-size:1.8rem;color:var(--text)">Registration Submitted!</h2>
                <p style="color:var(--muted);margin:16px 0 24px">Your team registration is pending verification. We will review your details and activate your account shortly.</p>
                <a href="<?= BASE_URL ?>/team/login.php" class="btn btn-red btn-block" style="height:48px;font-size:1rem">Go to Login</a>
            </div>
        <?php else: ?>
            
            <?php if ($err): ?>
                <div class="alert alert-error animate-shake" style="max-width:800px;margin:0 auto 20px">
                    <i data-lucide="alert-circle" class="w-4 h-4 inline"></i> <?= e($err) ?>
                </div>
            <?php endif; ?>

            <div class="reg-card glass animate-fade-in">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="section-title">
                        <i data-lucide="shield" class="w-5 h-5"></i> Team Information
                    </div>
                    
                    <div class="fr">
                        <div class="fg">
                            <label class="fl">Team Name *</label>
                            <input name="team_name" class="fi" required placeholder="e.g. Kigali Eagles FC" value="<?= e($tname ?? '') ?>">
                        </div>
                        <div class="fg">
                            <label class="fl">Sport *</label>
                            <select name="sport_id" class="fi" required>
                                <option value="">Select sport</option>
                                <?php foreach ($sports as $sp): ?>
                                    <option value="<?= $sp['id'] ?>" <?= (isset($sport) && $sport==$sp['id'])?'selected':'' ?>><?= e($sp['icon']) ?> <?= e($sp['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="fr">
                        <div class="fg">
                            <label class="fl">City / District</label>
                            <input name="city" class="fi" placeholder="e.g. Gasabo" value="<?= e($city ?? '') ?>">
                        </div>
                        <div class="fg">
                            <label class="fl">Team Logo</label>
                            <input name="logo" type="file" class="fi" accept="image/*">
                        </div>
                    </div>

                    <div class="fg">
                        <label class="fl">Team Phone</label>
                        <input name="phone" class="fi" placeholder="+250 788 000 000" value="<?= e($phone ?? '') ?>">
                    </div>

                    <div style="height:1px;background:var(--border);margin:32px 0"></div>

                    <div class="section-title">
                        <i data-lucide="user" class="w-5 h-5"></i> Manager Account
                    </div>

                    <div class="fr">
                        <div class="fg">
                            <label class="fl">Username *</label>
                            <input name="username" class="fi" required placeholder="Choose a username" value="<?= e($uname ?? '') ?>">
                        </div>
                        <div class="fg">
                            <label class="fl">Email Address *</label>
                            <input name="email" type="email" class="fi" required placeholder="manager@team.rw" value="<?= e($email ?? '') ?>">
                        </div>
                    </div>

                    <div class="fg">
                        <label class="fl">Account Password *</label>
                        <input name="password" type="password" class="fi" required placeholder="Minimum 8 characters">
                    </div>

                    <button type="submit" class="btn btn-red btn-block" style="height:52px;font-size:1.1rem;margin-top:20px;border-radius:12px">
                        Complete Registration <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </button>
                    
                    <div style="text-align:center;margin-top:20px;color:var(--muted);font-size:0.9rem">
                        Already have a team account? <a href="login.php" style="color:var(--red);font-weight:700">Login here</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__.'/../includes/footer.php'; ?>
