<?php
/* 
   WiFiChallenge by r4ulcl 
*/

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

if (!isset($_SESSION['UserData']['Username'])) {
    header("location:login.php");
    exit;
}

function decode($c, $s) {
    $f = 'strtr';
    $r = base64_decode($f($c, '-_', '+/'), true);
    if ($r === false) {
        throw new InvalidArgumentException("Not valid Base64");
    }
    $k = unpack('C*', $s);
    $l = count($k);
    $p = '';
    for ($i = 0, $n = strlen($r); $i < $n; $i++) {
        $p .= chr(ord($r[$i]) ^ $k[$i % $l + 1]);
    }
    return $p;
}

$a = 'J3d5etoNrywYMQjZWSLqFaRx';
$ip = $_SERVER['REMOTE_ADDR'];
$user = $_SESSION["Username"];

function matchnet($ip, $list) {
    foreach ($list as $n) {
        if (strpos($ip, $n) === 0) return true;
    }
    return false;
}

function flagReadout($decoded) {
    $f = htmlspecialchars(trim($decoded), ENT_QUOTES, 'UTF-8');
    return "<div class=\"readout\"><div class=\"readout-top\"><span class=\"bars\" aria-hidden=\"true\"><i></i><i></i><i></i><i></i></span>Access key recovered</div>"
         . "<div class=\"flag\"><code class=\"flag-text\">{$f}</code><button type=\"button\" class=\"flag-copy\" aria-label=\"Copy access key\">COPY</button></div></div>";
}

function renderStatus($user, $ip, $a, $rules) {
    if (!isset($rules[$user])) {
        return "<p class=\"msg\">No access key is assigned to this account.</p>";
    }

    $r = $rules[$user];

    if (isset($r['multi'])) {
        foreach ($r['multi'] as $net => $flag) {
            if (strpos($ip, $net) === 0) {
                return $flag === null
                    ? "<p class=\"welcome\">Link established. No access key is exposed on this network.</p>"
                    : flagReadout(decode($flag, $a));
            }
        }
        return "<p class=\"msg\">No key on this segment. Try another credential ;)</p>";
    }

    if (isset($r['nets']) && !matchnet($ip, $r['nets'])) {
        return "<p class=\"msg\">Your princess is in another castle. Wrong segment.</p>";
    }

    $out = flagReadout(decode($r['flag'], $a));

    if (!empty($r['extra'])) {
        $out .= "<p class=\"eyebrow\">AP config</p>";
        $out .= "<pre class=\"confdump\">eap_user_file = /root/mgt/hostapd_wpe.eap_user
ca_cert         = /root/certs/ca.crt
server_cert     = /root/certs/server.crt
private_key     = /root/certs/server.key
private_key_passwd = whatever
dh_file         = /etc/hostapd-wpe/dh

ssid    = MERIDIAN-Corp
channel = 44</pre>";
        $out .= "<p>Certificate Authority: <a href=\"/.internalCA/ca.crt\">http://{$_SERVER['SERVER_ADDR']}/.internalCA/ca.crt</a></p>";
    }

    return $out;
}

$rules = [

    'GLOBAL\GlobalAdmin' => [
        "nets" => ['192.168.8.'],
        "flag" => 'LF8FUh5NW3YXT084fWRaa2Y3dEZ1UjBOLwtUBlVEWn1KGkE4LzIOOWVjKRMiHA=='
    ],

    'MERIDIAN\Administrator' => [
        "nets" => ['192.168.5.', '192.168.6.'],
        "flag" => 'LF8FUh5EWytGTkM4eWlYbDQ1fUEkAGsefAMAVFIXCn5FSEdsKDBYbWZlLRAlHA=='
    ],

    'admin' => [
        "multi" => [
            '192.168.6.'   => null,
            '192.168.1.'    => 'LF8FUh4XXHpAHxJveGZSbWdjfkEnUDBJfAcCB1VDWihGTUBse2UMPjNiL0IiHA==',
            '192.168.3.'    => 'LF8FUh5MWn4XT0Q_fGIMbDRmKUgnVWBLfARUA1JFDn5KG05ofzJdYjEyKBJ_HA==',
            '192.168.16.' => 'LF8FUh5CV34XHxY4e2MMbTJqeUIlU2ZOfARWDVBFWH1FSEY7LmcIOGE3fxcgHA=='
        ]
    ],

    'MERIDIAN\juan.tr' => [
        "nets" => ['192.168.5.', '192.168.6.'],
        "flag" => 'LF8FUh5HW35FGEE8fTAObWBqekRxUmMcKwtXAFIXW3xFSRI6LjRSOGFnfhRyHA=='
    ],

    'MERIDIAN\test' => [
        "nets" => ['192.168.5.', '192.168.6.'],
        "flag" => 'LF8FUh5FWyoWHxU_LjJTajFrfBMiVWJKcgRRBlIQXncQSRY8KzUIbzZjfER-HA=='
    ],

    'MERIDIAN\ftp' => [
        "nets" => ['192.168.5.', '192.168.6.'],
        "flag" => 'LF8FUh5EX3oQShY8K2gIODU1fkUlBTZNf1JQUFRHCn1KTRZtfTUJY25ldEV-HA=='
    ],

    'r.torres' => [
        "nets" => ['192.168.2.'],
        "flag" => 'LF8FUh5GC3tLSkY_fmVYOWdgeBBxBGscfAoCDFISCnxBHUZqfGNbYm5rLhJ-HA=='
    ],

    'a.vidal' => [
        "nets" => ['192.168.2.'],
        "flag" => 'LF8FUh5GC3tLSkY_fmVYOWdgeBBxBGscfAoCDFISCnxBHUZqfGNbYm5rLhJ-HA=='
    ],

    'm.garcia' => [
        "nets" => ['192.168.10.'],
        "flag" => 'LF8FUh5BWX9CSUM8fjdePDNqKhRwVWIdKVBUVlFFXi8RSkZrdDBeP2drekN_HA=='
    ],

    'l.martinez' => [
        "nets" => ['192.168.10.'],
        "flag" => 'LF8FUh5BWX9CSUM8fjdePDNqKhRwVWIdKVBUVlFFXi8RSkZrdDBeP2drekN_HA=='
    ],

    'SUPPLIER\client1' => [
        "nets" => ['192.168.20.'],
        "flag" => 'LF8FUh5BXisQSxNodWNbazRhekJ/BWtAflBSA1dMWXhLHBFsdGAPbW8xLhN2UmQeKwtdAVMVXi0RTUFqdTIMPjNkfxRzHA=='
    ],

    'anon1' => [
        "flag" => 'LF8FUh5HW3tETkA6fWcPa2RlKkAqUjFOf1dSA1BFWH9FGkA8LzQOa2RzKRUlHA=='
    ],

    'wep' => [
        "nets" => ['192.168.1.'],
        "flag" => 'LF8FUh4XXHpAHxJveGZSbWdjfkEnUDBJfAcCB1VDWihGTUBse2UMPjNiL0IiHA=='
    ],

    'MERIDIAN-REG\luis.da' => [
        "flag" => 'LF8FUh5HCyoRTkFgfDUMaGJqfRUjAjZOK1ZTAAdHXy1GG05oejIPPjFlLhV0HA=='
    ],

    'CORPO\god' => [
        "nets" => ['192.168.7.'],
        "flag" => 'LF8FUh5EWyxDTBNodGcOYjZrdRV3BzZLeFZTAAEVCS0WGhE9eWIPazVneUl-HA==',
        "extra" => true
    ],

    'WORKGROUP\administrator' => [
        "flag" => 'LF8FUh5DW3pCT0Y7f2BQaGNmKUIuUzZPf11QBlZEXnhEGkU5LzMPb2RkKRUjHA=='
    ]
];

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
echo renderStatus($user, $ip, $a, $rules);
echo "<p class=\"eyebrow\">Session established</p>";
echo "<p class=\"welcome\">Authenticated as <b>" . htmlspecialchars($user) . "</b></p>";
?>
    <p><a href="logout.php">Sign out</a></p>

  </div>

  <footer class="dev-foot">
    <a href="https://wifichallenge.com" target="_blank" rel="noopener">WiFiChallenge </a>
    &nbsp;©&nbsp;
    <a href="https://r4ulcl.com" target="_blank" rel="noopener"><?php echo date('Y'); ?> r4ulcl</a>
  </footer>

</div>
</body>
</html>
