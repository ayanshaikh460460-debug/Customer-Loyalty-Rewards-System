<?php
declare(strict_types=1); require_once __DIR__.'/../db.php'; require_once __DIR__.'/../includes/session.php'; require_customer_login();
$notice='';$kind='';
if(!empty($_SESSION['claim_flash'])){$notice=$_SESSION['claim_flash']['message'];$kind=$_SESSION['claim_flash']['kind'];unset($_SESSION['claim_flash']);}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf_token($_POST['csrf_token']??null)){ $notice='Invalid request. Refresh the page and try again.';$kind='error'; }
 else {
  $entered=strtoupper(trim($_POST['reward_code']??''));$normalized=preg_replace('/[^A-Z0-9]/','',$entered);
  if(!is_string($normalized)||!preg_match('/^[A-F0-9]{16}$/',$normalized)){$notice='Enter the 16-character code printed inside your product box.';$kind='error';}
  else {
   try{$pdo->beginTransaction();
    // Lock the exact code row. A concurrent claim must wait and then see redeemed status.
    $find=$pdo->prepare('SELECT reward_code_id,product_id,points_value,code_status FROM reward_codes WHERE code_hash=:hash FOR UPDATE');$find->execute(['hash'=>hash('sha256',$normalized)]);$code=$find->fetch();
    if(!$code){$log=$pdo->prepare("INSERT INTO reward_code_attempts(customer_id,attempted_code_hint,attempt_result) VALUES(:customer,:hint,'invalid')");try{$log->execute(['customer'=>(int)$_SESSION['customer_id'],'hint'=>substr($normalized,-4)]);}catch(Throwable $ignored){}throw new DomainException('This reward code is invalid.');}
    if($code['code_status']!=='unused'){$log=$pdo->prepare("INSERT INTO reward_code_attempts(customer_id,attempted_code_hint,attempt_result) VALUES(:customer,:hint,:result)");try{$log->execute(['customer'=>(int)$_SESSION['customer_id'],'hint'=>substr($normalized,-4),'result'=>$code['code_status']==='disabled'?'disabled':'already_used']);}catch(Throwable $ignored){}throw new DomainException('This reward code has already been used or is disabled.');}
    $customerCheck=$pdo->prepare("SELECT customer_id FROM customers WHERE customer_id=:id AND account_status='active' FOR UPDATE");$customerCheck->execute(['id'=>(int)$_SESSION['customer_id']]);if(!$customerCheck->fetch()){throw new DomainException('Your customer account is not active.');}
    $points=(int)$code['points_value']; if($points<1){throw new DomainException('This reward code has no valid points value.');}
    $mark=$pdo->prepare("UPDATE reward_codes SET code_status='redeemed',redeemed_by_customer_id=:customer,redeemed_at=NOW() WHERE reward_code_id=:code AND code_status='unused'");$mark->execute(['customer'=>(int)$_SESSION['customer_id'],'code'=>(int)$code['reward_code_id']]);if($mark->rowCount()!==1){throw new DomainException('This reward code has already been claimed.');}
    $balance=$pdo->prepare('UPDATE customers SET points_balance=points_balance+:points WHERE customer_id=:customer');$balance->execute(['points'=>$points,'customer'=>(int)$_SESSION['customer_id']]);
    $tx=$pdo->prepare("INSERT INTO points_transactions(customer_id,reward_code_id,transaction_type,points_change,description) VALUES(:customer,:code,'earn',:points,:description)");$tx->execute(['customer'=>(int)$_SESSION['customer_id'],'code'=>(int)$code['reward_code_id'],'points'=>$points,'description'=>'Points earned by claiming a product box reward code']);
    $pdo->commit();$_SESSION['claim_flash']=['kind'=>'success','message'=>"Code accepted! {$points} loyalty points have been added to your account."];
   }catch(DomainException $e){if($pdo->inTransaction())$pdo->rollBack();$result=str_contains(strtolower($e->getMessage()),'invalid')?'invalid':(str_contains(strtolower($e->getMessage()),'disabled')?'disabled':'already_used');try{$log=$pdo->prepare('INSERT INTO reward_code_attempts(customer_id,attempted_code_hint,attempt_result) VALUES(:customer,:hint,:result)');$log->execute(['customer'=>(int)$_SESSION['customer_id'],'hint'=>substr($normalized,-4),'result'=>$result]);}catch(Throwable $ignored){}$_SESSION['claim_flash']=['kind'=>'error','message'=>$e->getMessage()];}
   catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();error_log('Reward code claim failed: '.$e->getMessage());$_SESSION['claim_flash']=['kind'=>'error','message'=>'We could not process this code right now. Please try again.'];}
   header('Location: claim_code.php');exit;
  }
 }
}
function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Claim Box Reward</title><link rel="stylesheet" href="../assets/css/rewards.css"></head><body><header class="bar"><a href="dashboard.php">My Dashboard</a><a href="logout.php">Logout</a></header><main class="panel narrow"><h1>Claim Product Box Points</h1><p>Enter the unique reward code printed inside your product box. Points are set by the factory and cannot be edited here.</p><?php if($notice):?><p class="<?=e($kind)?>"><?=e($notice)?></p><?php endif;?><form method="post" autocomplete="off"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><label>Reward code<input name="reward_code" maxlength="24" placeholder="ABCD-EF12-3456-7890" required></label><button type="submit">Verify and Claim Points</button></form><p><a href="dashboard.php">Back to dashboard</a></p></main></body></html>
