<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db_connect.php'; // should set $conn (mysqli)

// safe fallback
$out = [
  'summary'=>[],
  'alumni_by_year'=>['labels'=>[],'data'=>[]],
  'event_participation'=>['labels'=>[],'data'=>[]],
  'recent'=>[],
  'kpi'=>[],
  'chat'=>[]
];

if(!isset($conn) || !($conn instanceof mysqli)){
  echo json_encode($out);
  exit;
}

// 1) summary counts
$out['summary']['alumni'] = (int) $conn->query("SELECT COUNT(*) AS c FROM alumni")->fetch_assoc()['c'] ?? 0;
$out['summary']['new_today'] = (int) $conn->query("SELECT COUNT(*) AS c FROM alumni WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0;
$out['summary']['upcoming_events'] = (int) $conn->query("SELECT COUNT(*) AS c FROM events WHERE event_date >= CURDATE()")->fetch_assoc()['c'] ?? 0;
$next = $conn->query("SELECT title FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 1");
$out['summary']['next_event'] = $next && $next->num_rows ? $next->fetch_assoc()['title'] : null;
$out['summary']['jobs'] = (int) $conn->query("SELECT COUNT(*) AS c FROM jobs WHERE status='pending'")->fetch_assoc()['c'] ?? 0;
$out['summary']['open_jobs'] = (int) $conn->query("SELECT COUNT(*) AS c FROM jobs WHERE status='open'")->fetch_assoc()['c'] ?? 0;
$out['summary']['donors'] = (int) $conn->query("SELECT COUNT(*) AS c FROM donations")->fetch_assoc()['c'] ?? 0;
$out['summary']['donation_month'] = (int) $conn->query("SELECT SUM(amount) AS s FROM donations WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())")->fetch_assoc()['s'] ?? 0;

// 2) alumni_by_year
$rs = $conn->query("SELECT YEAR(created_at) AS y, COUNT(*) AS c FROM alumni GROUP BY y ORDER BY y ASC");
$labels=[]; $data=[];
if($rs){
  while($r=$rs->fetch_assoc()){ $labels[] = (string)$r['y']; $data[] = (int)$r['c']; }
}
$out['alumni_by_year'] = ['labels'=>$labels,'data'=>$data];

// 3) event_participation (example: count participants per event type if you have table)
$rs2 = $conn->query("SELECT category AS cat, COUNT(*) AS c FROM event_participants GROUP BY category LIMIT 6");
$labels=[]; $data=[];
if($rs2 && $rs2->num_rows){
  while($r=$rs2->fetch_assoc()){ $labels[] = $r['cat']; $data[] = (int)$r['c']; }
} else {
  // fallback: counts per event type from events.category
  $rs3 = $conn->query("SELECT category AS cat, COUNT(*) AS c FROM events GROUP BY category LIMIT 6");
  if($rs3){
    while($r=$rs3->fetch_assoc()){ $labels[] = $r['cat']; $data[] = (int)$r['c']; }
  }
}
$out['event_participation'] = ['labels'=>$labels,'data'=>$data];

// 4) recent activities (simple last 6 actions from an activities table)
$rs4 = $conn->query("SELECT text, type, created_at FROM activity_log ORDER BY created_at DESC LIMIT 8");
$recent=[];
if($rs4){
  while($r=$rs4->fetch_assoc()){
    $recent[] = ['text'=>$r['text'],'type'=>$r['type'] ?? 'info','ts'=>$r['created_at']];
  }
}
$out['recent'] = $recent;

// 5) kpi
$out['kpi']['feedback'] = (int) ($conn->query("SELECT COUNT(*) AS c FROM feedback")->fetch_assoc()['c'] ?? 0);
$out['kpi']['gallery'] = (int) ($conn->query("SELECT COUNT(*) AS c FROM gallery")->fetch_assoc()['c'] ?? 0);
$out['kpi']['profiles'] = (int) ($conn->query("SELECT COUNT(*) AS c FROM friends_profiles")->fetch_assoc()['c'] ?? 0);
$out['kpi']['attendance'] = (int) ($conn->query("SELECT SUM(attendance) AS s FROM events_attendance")->fetch_assoc()['s'] ?? 0);

// 6) chat summary (basic)
$out['chat']['unread'] = (int) ($conn->query("SELECT COUNT(*) AS c FROM messages WHERE is_read=0")->fetch_assoc()['c'] ?? 0);
$out['chat']['active'] = (int) ($conn->query("SELECT COUNT(DISTINCT conversation_id) AS c FROM messages WHERE created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['c'] ?? 0);

echo json_encode($out, JSON_UNESCAPED_UNICODE|JSON_NUMERIC_CHECK);
exit;
