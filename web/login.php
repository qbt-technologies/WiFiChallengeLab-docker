<?php
/* 
   WiFiChallenge by r4ulcl 
*/

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

if (isset($_SESSION['Username'])) {
  header("Location: index.php");
  exit;
}

function decode($c,$s){
    $f='strtr';
    $r=base64_decode($f($c,'-_','+/'),true);
    if($r===false){
        throw new InvalidArgumentException("Not valid Base64");
    }
    $k=unpack('C*',$s); $l=count($k); $p='';
    for($i=0,$n=strlen($r);$i<$n;$i++){
        $p.=chr(ord($r[$i])^$k[$i%$l+1]);
    }
    return $p;
}

$a = 'J3d5etoNrywYMQjZWSLqFaRx';

$logins = array(
    'GLOBAL\GlobalAdmin'      => decode('GUYUUBcnGj4XCyQ8LiQYPxdyDA==', $a),
    'MERIDIAN\Administrator'     => decode('GUYUUBcnCi0HCxIZbBE=', $a),
    'MERIDIAN\juan.tr'           => decode('KEYIWQEbCD1DS0Rt', $a),
    'MERIDIAN\test'      => decode('J1wKXgAN', $a),
    'MERIDIAN\ftp'       => decode('ewFXAVBCWHY=', $a),
    'MERIDIAN-REG\luis.da'           => decode('PwtdUg1CV29EHxQveGcPPg==', $a),
    'CORPO\god'         => decode('PlwJWBxF', $a),
    'admin'            => decode('K1cJXAs=', $a),
    'r.torres'            => decode('BWoCcQYhIR8HQCcaIjsI', $a),
    'a.vidal'            => decode('eEJSBQ8bFikxOz0IOBcF', $a),
    'm.garcia'            => decode('AEoIBAwFVxsTEy1oKxQh', $a),
    'l.martinez'            => decode('f38VQhIXDCMmHkEafmgT', $a),
    'wep'    => decode('ewIGV1ZHDCpHTA==', $a),
    'anon1'            => decode('OlIXRhIbHSpD', $a),
    'SUPPLIER\client1'            => decode('GAEpYh9HXQMfQC9qKgAFaDEJLxQUESQfEAZRBwoO', $a)
);

if (isset($_POST['Submit'])) {

  $Username = $_POST['Username'] ?? '';
  $Password = $_POST['Password'] ?? '';

  if (isset($logins[$Username]) && hash_equals($logins[$Username], (string) $Password)) {

    $_SESSION['UserData']['Username'] = $Username;
    $_SESSION['Username'] = $Username;

    header("location:index.php");
    exit;
  } else {
    $msg = "<span style='color:red'>Invalid Login Details</span>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WiFi Router Configuration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<script src="script.js"></script>

<div class="content">

  <header class="dev">
    <div class="leds">
      <span class="led"><i class="dot g"></i>PWR</span>
      <span class="led"><i class="dot a blink"></i>LINK</span>
      <span class="led"><i class="dot g"></i>2.4G</span>
      <span class="led"><i class="dot g"></i>5G</span>
      <span class="led"><i class="dot b"></i>WAN</span>
    </div>
    <div class="dev-id">
      <span class="dev-model">WCX-1900</span>
      <span class="dev-fw">fw </span>
    </div>
  </header>

  <div class="dev-body">
<?php

# AUTO-LOGIN FOR GLOBAL ADMIN
if (strpos($_SERVER['REMOTE_ADDR'], '192.168.8.') === 0) {
  $_SESSION['UserData']['Username'] = 'GLOBAL\GlobalAdmin';
  $_SESSION['Username'] = 'GLOBAL\GlobalAdmin';
  header("location:index.php");
  exit;
}

# ALL FLAGS (replaced by envsubst)
$FLAG_MGT_RELAY_tls        = decode('LF8FUh5HCyoRTkFgfDUMaGJqfRUjAjZOK1ZTAAdHXy1GG05oejIPPjFlLhV0HA==', $a);
$FLAG_MGT_RELAY_tablets    = decode('LF8FUh4QCncWThU8f2FfPjFgLUhyU2AafVUBBVBAVndHGBY6eGYJbmYxKBMkHA==', $a);
$flag_wps                 = decode('LF8FUh5MWn4XT0Q_fGIMbDRmKUgnVWBLfARUA1JFDn5KG05ofzJdYjEyKBJ_HA==', $a);
$flag_wep                 = decode('LF8FUh4XXHpAHxJveGZSbWdjfkEnUDBJfAcCB1VDWihGTUBse2UMPjNiL0IiHA==', $a);
$flag_bruteforce          = decode('LF8FUh4VXndAHEBgfWheb2IwLkAgBzZJLgFXAFARWH4XSxI_fTdeOTQwdEB3HA==', $a);
$flag_downgrade           = decode('LF8FUh4SW3hAQBVtLmNYbGRlKhB2ADdPeFYGAAFFDChLGhY_dWkIbjIwLhQjHA==', $a);
$flag_6ghz                = decode('LF8FUh5HWy0QGEBpeWkLODFkLUNzUGZJKFFdAlFFW35BQBFgfyw=', $a);
$flag_roam                = decode('LF8FUh5DCX0RQBZoKGcIaDNreEFzAmMdc1VTBQRHDXgWSxRhKGULbzFjfUh0HA==', $a);

function loginflag($flag) {
  $f = htmlspecialchars(trim($flag), ENT_QUOTES, 'UTF-8');
  echo "<div class=\"readout\"><div class=\"readout-top\"><span class=\"bars\" aria-hidden=\"true\"><i></i><i></i><i></i><i></i></span>Access key recovered</div>"
     . "<div class=\"flag\"><code class=\"flag-text\">{$f}</code><button type=\"button\" class=\"flag-copy\" aria-label=\"Copy access key\">COPY</button></div></div>";
}

if (strpos($_SERVER['REMOTE_ADDR'], '192.168.7.') === 0)
  loginflag($FLAG_MGT_RELAY_tls);

if (strpos($_SERVER['REMOTE_ADDR'], '192.168.18.') === 0)
  loginflag($FLAG_MGT_RELAY_tablets);

if (strpos($_SERVER['REMOTE_ADDR'], '192.168.3.') === 0)
  loginflag($flag_wps);

if (strpos($_SERVER['REMOTE_ADDR'], '192.168.1.') === 0)
  loginflag($flag_wep);

if (strpos($_SERVER['REMOTE_ADDR'], '192.168.14.') === 0)
  loginflag($flag_bruteforce);

if (strpos($_SERVER['REMOTE_ADDR'], '192.168.15.') === 0)
  loginflag($flag_downgrade);

if (strpos($_SERVER['REMOTE_ADDR'], '192.168.19.') === 0)
  loginflag($flag_6ghz);

# Campus PMKID AP: flag from the wifi-campus AP subnet.
if (strpos($_SERVER['REMOTE_ADDR'], '192.168.21.') === 0)
  loginflag($flag_roam);

$essidByManagementIp = [
  '192.168.10.1'                  => 'Hotel_Marbell_Free',
  '192.168.1.1'                  => 'Farmacia_Lopez',
  '192.168.2.1'                  => 'CafeDelSol_5G',
  '192.168.3.1'                  => 'Congreso_Tech2025',
  '192.168.16.1'           => 'Airport_WiFi',
  '192.168.5.1'                  => 'MERIDIAN-Corp',
  '192.168.6.1'                 => 'MERIDIAN-Corp',
  '192.168.7.1'            => 'MERIDIAN-Regional',
  '192.168.18.1'    => 'MERIDIAN-Tablets',
  '192.168.8.1'              => 'MERIDIAN-Global',
  '192.168.17.1'              => 'MERIDIAN-Legacy',
  '192.168.9.1'              => 'wifi-passpoint',
  '192.168.15.1'            => 'MERIDIAN-IT',
  '192.168.14.1'           => 'SysAdmin_Net',
  '192.168.19.1'                 => 'Laboratorio_I+D',
  '192.168.20.1'                  => 'CentroComercial_Free',
  '192.168.21.1'                => 'Universidad_AD',
  '192.168.30.1'               => 'MOVISTAR_JYG2',
  '192.168.11.1'               => 'WIFI-JUAN',
  '192.168.12.1'               => 'vodafone7123',
  '192.168.13.1'               => 'MiFibra-5-D6G3',
];
$essid = $essidByManagementIp[$_SERVER['SERVER_ADDR'] ?? ''] ?? 'unknown';

?>

    <p class="eyebrow">Authentication required</p>

    <div class="plate">
      <div class="plate-row"><span class="k">Model</span><span class="v">WCX-1900 · dual-band AP</span></div>
      <div class="plate-row"><span class="k">ESSID</span><span class="v"><?php echo htmlspecialchars($essid, ENT_QUOTES, 'UTF-8'); ?></span></div>
      <div class="plate-row"><span class="k">Mgmt IP</span><span class="v"><?php echo htmlspecialchars($_SERVER['SERVER_ADDR'] ?? 'router.local'); ?></span></div>
      <div class="plate-row"><span class="k">Session</span><span class="v sig">● unauthenticated</span></div>
    </div>

    <!-- LOGIN UI -->
    <form action="login.php" method="post" name="Login_Form">
      <?php if (isset($msg)) { ?><div class="msg"><?php echo $msg; ?></div><?php } ?>

      <div class="field">
        <label for="Username">Username</label>
        <input id="Username" name="Username" type="text" class="Input" autocomplete="username" placeholder="username">
      </div>

      <div class="field">
        <label for="Password">Password</label>
        <input id="Password" name="Password" type="password" class="Input" autocomplete="current-password" placeholder="••••••••">
      </div>

      <input name="Submit" type="submit" value="Authenticate" class="Button3">
    </form>
  </div>

  <!-- FOOTER COPYRIGHT -->
  <footer class="dev-foot">
    <a href="https://wifichallenge.com" target="_blank" rel="noopener">WiFiChallenge </a>
    &nbsp;©&nbsp;
    <a href="https://r4ulcl.com" target="_blank" rel="noopener"><?php echo date('Y'); ?> r4ulcl</a>
  </footer>

</div>
</body>
</html>
