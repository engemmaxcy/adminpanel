<?php
require_once('../config.php');
Class Master extends DBConnection {
	private $settings;
	public function __construct(){
		global $_settings;
		$this->settings = $_settings;
		parent::__construct();
	}
	public function __destruct(){
		parent::__destruct();
	}
	function capture_err(){
		if(!$this->conn->error)
			return false;
		else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
			return json_encode($resp);
			exit;
		}
	}
	function save_shop_type(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `shop_type_list` where `name` = '{$name}' and delete_flag = 0 ".(!empty($id) ? " and id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = "Shop Type already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `shop_type_list` set {$data} ";
			}else{
				$sql = "UPDATE `shop_type_list` set {$data} where id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New Shop Type successfully saved.";
				else
				$resp['msg'] = " Shop Type successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function delete_shop_type(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `shop_type_list` set delete_flag = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Shop Type successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_category(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		
		$check = $this->conn->query("SELECT * FROM `category_list` where `name` = '{$name}' and vendor_id = '{$vendor_id}' and delete_flag = 0 ".(!empty($id) ? " and id != {$id} " : "")." ")->num_rows;
		if($this->capture_err())
			return $this->capture_err();
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = " Category already exists.";
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `category_list` set {$data} ";
			}else{
				$sql = "UPDATE `category_list` set {$data} where id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$resp['status'] = 'success';
				if(empty($id))
				$resp['msg'] = " New Category successfully saved.";
				else
				$resp['msg'] = " Category successfully updated.";
			}else{
				$resp['status'] = 'failed';
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}
		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function delete_category(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `category_list` set delete_flag = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Category successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function save_product(){
		$_POST['description'] = htmlentities($_POST['description']);
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `product_list` where vendor_id = '{$vendor_id}' and `name` = '{$name}' and delete_flag = 0 ".(!empty($id) ? " and id != '{$id}'" : ""))->num_rows;
		if($check > 0){
			$resp['status'] = 'failed';
			$resp['msg'] = ' Product Name Already exists.';
		}else{
			if(empty($id)){
				$sql = "INSERT INTO `product_list` set {$data} ";
			}else{
				$sql = "UPDATE `product_list` set {$data} where id = '{$id}' ";
			}
			$save = $this->conn->query($sql);
			if($save){
				$pid = empty($id) ? $this->conn->insert_id : $id;
				$resp['pid'] = $pid;
				$resp['status'] = 'success';
				if(empty($id))
					$resp['msg'] = " New Product successfully saved.";
				else
					$resp['msg'] = " Product successfully updated.";
				
				if(isset($_FILES['img']) && $_FILES['img']['tmp_name'] != ''){
					if(!is_dir(base_app."uploads/products"))
					mkdir(base_app."uploads/products");
					$fname = 'uploads/products/'.($pid).'.png';
					$dir_path =base_app. $fname;
					$upload = $_FILES['img']['tmp_name'];
					$type = mime_content_type($upload);
					$allowed = array('image/png','image/jpeg');
					if(!in_array($type,$allowed)){
						$resp['msg']=" But Image failed to upload due to invalid file type.";
					}else{
						
				
						list($width, $height) = getimagesize($upload);
						$new_height = $height; 
						$new_width = $width; 
						$t_image = imagecreatetruecolor($new_width, $new_height);
						imagealphablending( $t_image, false );
						imagesavealpha( $t_image, true );
						$gdImg = ($type == 'image/png')? imagecreatefrompng($upload) : imagecreatefromjpeg($upload);
						imagecopyresampled($t_image, $gdImg, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
						if($gdImg){
								if(is_file($dir_path))
								unlink($dir_path);
								$uploaded_img = imagepng($t_image,$dir_path);
								imagedestroy($gdImg);
								imagedestroy($t_image);
								if(isset($uploaded_img) && $uploaded_img == true){
									$qry = $this->conn->query("UPDATE `product_list` set image_path = concat('{$fname}','?v=',unix_timestamp(CURRENT_TIMESTAMP)) where id = '$pid' ");
								}
						}else{
						$resp['msg']=" But Image failed to upload due to unkown reason.";
						}
					}
					
				}
			}else{
				$resp['status'] = 'failed';
				if(empty($id))
					$resp['msg'] = " Product has failed to save.";
				else
					$resp['msg'] = " Product has failed to update.";
				$resp['err'] = $this->conn->error."[{$sql}]";
			}
		}

		if($resp['status'] == 'success')
			$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function delete_product(){
		extract($_POST);
		$del = $this->conn->query("UPDATE `product_list` set `delete_flag` = 1 where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success'," Product successfully deleted.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);

	}
	function add_like(){
		$_POST['client_id'] = $this->settings->userdata('id');
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM like_list where vendor_id = '{$vendor_id}' && client_id = '{$client_id}'")->num_rows;
		if($check > 0){
			$check1 = $this->conn->query("SELECT * FROM like_list where vendor_id = '{$vendor_id}' && client_id = '{$client_id}' && delete_flag = '0'")->num_rows;
			if($check1 > 0){
				$sql = "UPDATE like_list set delete_flag = 1 where vendor_id = '{$vendor_id}' && client_id = '{$client_id}' && delete_flag = '0'";
			}else{
				$sql = "UPDATE like_list set delete_flag = 0 where vendor_id = '{$vendor_id}' && client_id = '{$client_id}' && delete_flag = '1'";
			}
			
		}else{
			$sql = "INSERT INTO like_list set {$data}";
		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " You reacted to this seller";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Failed to react.";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function add_deposit(){
		$amount = $_POST['amount'];
		$user_id = $_POST['user'];
		$transid = $_POST['payid'];
		$payer = $_POST['payer'];
		$message = "Deposit for $amount has been sent for approval.";
		$check = $this->conn->query("SELECT * FROM vendor_list where id = '$user_id' && delete_flag = 0")->num_rows;
		if($check > 0){
			$sql = "INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Deposit', '$user_id', '$amount', '$transid', '0')";
			$qry1 = $this->conn->query("INSERT INTO pending_deposits (phone_number, from_id, amount, trans_id, status) VALUES ('$payer', '$user_id', '$amount', '$transid', '0')");
			$qry2 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user_id', '$message')");
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Request Sent For Approval ";

		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Request Sent For Approval ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to connect";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../?page=deposit" );
		exit;
	}
	function make_withdraw(){
		$amount = $_POST['amount'];
		$user_id = $_POST['user'];
		$account = $_POST['account'];
		$number = $_POST['payer'];
		$transid = rand(10000,100000);
		$message = "Your withdraw for $amount will be approved in less than 30minutes, you will be notified upon approval";
		$accountbal = $this->conn->query("SELECT balance as accountbal FROM vendor_list where id = $user_id ")->fetch_assoc()['accountbal'];
		$newaccountbal = $accountbal - $amount;
		$check = $this->conn->query("SELECT * FROM vendor_list where id = '$user_id' && delete_flag = 0")->num_rows;
		if($check > 0){
			$sql = "INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Withdrawn', '$user_id', '$amount', '$transid', '0')";
			$qry1 = $this->conn->query("UPDATE vendor_list set balance = '$newaccountbal' where id = $user_id");
			$qry2 = $this->conn->query("INSERT INTO pending_withdraws (account, number, from_id, amount, trans_id, status) VALUES ('$account', '$number', '$user_id', '$amount', '$transid', '0')");
			$qry3 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user_id', '$message')");
		
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Withdraw request sent ";

		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Withdraw request sent ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to withdraw ";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../?page=withdraw" );
		exit;
	}
	function buy_bot(){
		$amount = $_POST['amount'];
		$bot = $_POST['bot'];
		$user_id = $_POST['user'];
		$transid = rand(10000,100000);
		$botname = $this->conn->query("SELECT name as botname FROM bots_list where id = $bot ")->fetch_assoc()['botname'];
		$tradingbal = $this->conn->query("SELECT trading as tradingbal FROM vendor_list where id = $user_id ")->fetch_assoc()['tradingbal'];
		$newtradingbal = $tradingbal - $amount;
		$message = "Bot Purchase of $botname for amount UGX $amount successful ";
		$check = $this->conn->query("SELECT * FROM vendor_list where id = '$user_id' && delete_flag = 0")->num_rows;
		if($check > 0){
			$sql = "INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Bot Purshase', '$user_id', '$amount', '$transid', '1')";
			$qry1 = $this->conn->query("UPDATE vendor_list set trading = '$newtradingbal' where id = $user_id");
			$qry2 = $this->conn->query("INSERT INTO purshases (from_id, bot_id, status) VALUES ('$user_id', '$bot', '1')");
			$qry3 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user_id', '$message')");
		
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Purshased Bot succcessfully ";

		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Purshased Bot succcessfully ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to save";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../?page=earnings" );
		exit;
	}
	function add_savings(){
		$amount = $_POST['amount'];
		$user_id = $_POST['user'];
		$transid = rand(10000,100000);		
		$savingbal = $this->conn->query("SELECT savings as savingbal FROM vendor_list where id = $user_id ")->fetch_assoc()['savingbal'];
		$accountbal = $this->conn->query("SELECT balance as accountbal FROM vendor_list where id = $user_id ")->fetch_assoc()['accountbal'];
		$newsavingbal = $savingbal + $amount;
		$newaccountbal = $accountbal - $amount;
		$message = "You successfully added $amount to savings leaving a balance of $newaccountbal, your new savings balance: $newsavingbal";
		$check = $this->conn->query("SELECT * FROM vendor_list where id = '$user_id' && delete_flag = 0")->num_rows;
		if($check > 0){
			$sql = "INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Savings', '$user_id', '$amount', '$transid', '1')";
			$qry1 = $this->conn->query("UPDATE vendor_list set balance = '$newaccountbal', savings = '$newsavingbal' where id = $user_id");
			$qry2 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user_id', '$message')");
		
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Added to Savings ";

		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Added to Savings ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to save";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../?page=savings" );
		exit;
	}
	function add_tradings(){
		$amount = $_POST['amount'];
		$user_id = $_POST['user'];
		$transid = rand(10000,100000);
		$tradingbal = $this->conn->query("SELECT trading as tradingbal FROM vendor_list where id = $user_id ")->fetch_assoc()['tradingbal'];
		$accountbal = $this->conn->query("SELECT balance as accountbal FROM vendor_list where id = $user_id ")->fetch_assoc()['accountbal'];
		$newtradingbal = $tradingbal + $amount;
		$newaccountbal = $accountbal - $amount;
		$message = "You checked $amount into your Trading Account. Trading Account Balance is $newtradingbal and Account Balance is $newaccountbal";
		$check = $this->conn->query("SELECT * FROM vendor_list where id = '$user_id' && delete_flag = 0")->num_rows;
		if($check > 0){
			$sql = "INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Recharge', '$user_id', '$amount', '$transid', '1')";
			$qry1 = $this->conn->query("UPDATE vendor_list set balance = '$newaccountbal', trading = '$newtradingbal' where id = $user_id");
			$qry2 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user_id', '$message')");
		
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Added to Tradings ";

		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Added to Tradings ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to save";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../?page=earnings" );
		exit;
	}
	function withdraw_savings(){
		$amount = $_POST['amount'];
		$user_id = $_POST['user'];
		$transid = rand(10000,100000);
		$savingbal = $this->conn->query("SELECT savings as savingbal FROM vendor_list where id = $user_id ")->fetch_assoc()['savingbal'];
		$accountbal = $this->conn->query("SELECT balance as accountbal FROM vendor_list where id = $user_id ")->fetch_assoc()['accountbal'];
		$newsavingbal = $savingbal - $amount;
		$newaccountbal = $accountbal + $amount;
		$message = "You withdrew $amount from savings, your current savings balance is $newsavingbal and your Account balance is $newaccountbal";
		$check = $this->conn->query("SELECT * FROM vendor_list where id = '$user_id' && delete_flag = 0")->num_rows;
		if($check > 0){
			$sql = "INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Deposit', '$user_id', '$amount', '$transid', '1')";
			$qry1 = $this->conn->query("UPDATE vendor_list set balance = '$newaccountbal', savings = '$newsavingbal' where id = $user_id");
			$qry2 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user_id', '$message')");
		
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Withdraw sucessful ";

		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Withdraw sucessful ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to withdraw";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../?page=savings" );
		exit;
	}

	function reset_client_password(){
		$email = $_POST['email'];
		$check = $this->conn->query("SELECT * FROM client_list where email = '$email' && delete_flag = 0")->num_rows;
		if($check > 0){
			$qry = $this->conn->query("SELECT c.*, c.id as user, c.firstname as getta FROM client_list c where c.email = '$email'");
			if($qry->num_rows > 0){
				foreach($qry->fetch_assoc() as $k => $v){
					$$k=$v;
				}
			}
			$client_id = $user;
			$reset_code = rand(10000,100000);
			$check1 = $this->conn->query("SELECT * FROM reset_client_list where client_id = '$client_id'")->num_rows;
			if($check1 > 0){
				$sql = "UPDATE reset_client_list set delete_flag = 0, reset_code = '$reset_code' where client_id = '$client_id'";
			}else{
				$sql = "INSERT INTO reset_client_list (client_id, reset_code) VALUES ('$client_id', '$reset_code')";
			}			
	$data = array(
    'client' => $getta,
    'email' => $email,
    'resetcode' => $reset_code
);

$url = 'https://script.google.com/macros/s/AKfycbxNLL_URP6kaHuHXzpVrtfftwpPwSFAu92-Gxef4HIiZ6rqNrZsu6sR_MgeboF-59JjlQ/exec'; // Replace with your web app URL

$options = array(
    'http' => array(
        'header' => "Content-type: application/x-www-form-urlencoded\r\n",
        'method' => 'POST',
        'content' => json_encode($data)
    )
);

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Reset code sent to your email ";

		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Reset code sent to your email ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Email not found.";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../reset-password.php" );
		exit;
	}

	function check_reset_code(){
		$code = $_POST['resetcode'];
		$check = $this->conn->query("SELECT * FROM reset_client_list where reset_code = '$code' && delete_flag = 0")->num_rows;
		if($check > 0){
			$qry = $this->conn->query("SELECT c.*, c.client_id as user FROM reset_client_list c where c.reset_code = '$code' and c.delete_flag = 0");
			if($qry->num_rows > 0){
				foreach($qry->fetch_assoc() as $k => $v){
					$$k=$v;
				}
			}
			$client_id = $user;
			$password = md5(1234);
			$check1 = $this->conn->query("SELECT * FROM reset_client_list where client_id = '$client_id'")->num_rows;
			if($check1 > 0){
				$sql = "UPDATE reset_client_list set delete_flag = 1 where client_id = '$client_id'";
				$qry = $this->conn->query("UPDATE client_list set password = '$password' where id = '$client_id'");
			}else{
				echo "used key";
			}			
	
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Reset code sent to your email ";

		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Password has been Reset to 1234 ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Incorrect reset code.";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../login.php" );
		exit;
	}

	function jazz1(){
$user_to = $_POST['to_user'];
$user_from = $_POST['from_user'];
$message = $_POST['message'];
$newValue = '1';
$check = $this->conn->query("SELECT * FROM client_list WHERE id = '$user_from' and delete_flag = 1")->num_rows;
if ($check > 0) {
	$sql = "INSERT INTO messages (from_user, to_user, type, message, status, popped) VALUES ('$user_from', '$user_to', '1', '$message', '1', '1')";
} 		else{
	$sql = "INSERT INTO messages (from_user, to_user, type, message, status, popped) VALUES ('$user_from', '$user_to', '1', '$message', '1', '1')";

}		
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Message Sent";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Failed to Send.";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		        $sql = "UPDATE messages SET popped = 0 WHERE popped =1";
		        header("Location: " . $_SERVER['HTTP_REFERER']);
		        exit;

	}
	function get_messages(){
		$sql = "SELECT m.*, m.from_user as sender, m.message as msg, m.popped as seen, m.date_created as `sentdate` FROM `messages` m where from_user = '{$_settings->userdata('id')}' and to_user = $newid or from_user = $newid and to_user = '{$_settings->userdata('id')}' and `status` =1 order by date_created ASC";

    }


	function add_to_cart(){
		$_POST['client_id'] = $this->settings->userdata('id');
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$data .= " `{$k}`='{$this->conn->real_escape_string($v)}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM cart_list where product_id = '{$product_id}' && client_id = '{$client_id}'")->num_rows;
		if($check > 0){
			$sql = "UPDATE cart_list set quantity = quantity + {$quantity} where product_id = '{$product_id}' && client_id = '{$client_id}' ";
		}else{
			$sql = "INSERT INTO cart_list set {$data}";
		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Product has added to cart.";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " The product has failed to add to the cart.";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function update_cart_qty(){
		extract($_POST);
		$update_cart = $this->conn->query("UPDATE `cart_list` set `quantity` = '{$quantity}' where id = '{$cart_id}'");
		if($update_cart){
			$resp['status'] = 'success';
			$resp['msg'] = ' Product Quantity has updated successfully';
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = ' Product Quantity has failed to update';
			$resp['error'] = $this->conn->error;
		}
		
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function delete_cart(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `cart_list` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$resp['msg'] = " Cart Item has been deleted successfully.";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Cart Item has failed to delete.";
			$resp['error'] = $this->conn->error;
		}
		if($resp['status'] =='success'){
			$this->settings->set_flashdata('success',$resp['msg']);
		}
		return json_encode($resp);
	}
	function place_order(){
		extract($_POST);
		$inserted=[];
		$has_failed=false;
		$gtotal = 0;
		$vendors = $this->conn->query("SELECT * FROM `vendor_list` where id in (SELECT vendor_id from product_list where id in (SELECT product_id FROM `cart_list` where client_id ='{$this->settings->userdata('id')}')) order by `shop_name` asc");
		$prefix = date('Ym-');
		$code = sprintf("%'.05d",1);
		while($vrow = $vendors->fetch_assoc()):
			$data = "";
			while(true){
				$check = $this->conn->query("SELECT * FROM order_list where code = '{$prefix}{$code}' ")->num_rows;
				if($check > 0){
					$code = sprintf("%'.05d",ceil($code) + 1);
				}else{
					break;
				}
			}
			$ref_code = $prefix.$code;
			$data = "('{$ref_code}','{$this->settings->userdata('id')}','{$vrow['id']}','{$this->conn->real_escape_string($delivery_address)}')";
			$sql = "INSERT INTO `order_list` (`code`,`client_id`,`vendor_id`,`delivery_address`) VALUES {$data}";
			$save = $this->conn->query($sql);
			if($save){
				$oid = $this->conn->insert_id;
				$inserted[] = $oid;
				$data = "";
				$gtotal = 0 ;
				$products = $this->conn->query("SELECT c.*, p.name as `name`, p.price,p.image_path FROM `cart_list` c inner join product_list p on c.product_id = p.id where c.client_id = '{$this->settings->userdata('id')}' and p.vendor_id = '{$vrow['id']}' order by p.name asc");
				while($prow = $products->fetch_assoc()):
					$total = $prow['price'] * $prow['quantity'];
					$gtotal += $total;
					if(!empty($data)) $data .= ", ";
						$data .= "('{$oid}', '{$prow['product_id']}', '{$prow['quantity']}', '{$prow['price']}')";
				endwhile;
				$sql2 = "INSERT INTO `order_items` (`order_id`,`product_id`,`quantity`,`price`) VALUES {$data}";
				$save2= $this->conn->query($sql2);
				if($save2){
					$this->conn->query("UPDATE `order_list` set `total_amount` = '{$gtotal}' where id = '{$oid}'");
				}else{
					$has_failed = true;
					$resp['sql'] = $sql2;
					break;
				}
			}else{
				$has_failed = true;
				$resp['sql'] = $sql;
				break;
			}
		endwhile;
		if(!$has_failed){
			$resp['status'] = 'success';
			$resp['msg'] = " Order has been placed";
			$this->conn->query("DELETE FROM `cart_list` where client_id ='{$this->settings->userdata('id')}'");
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Order has failed to place";
			$resp['error'] = $this->conn->error;
			if(count($inserted) > 0){
				$this->conn->query("DELETE FROM `order_list` where id in (".(implode(',',array_values($inserted))).") ");
			}
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);

		return json_encode($resp);
	}
	function cancel_order(){
		extract($_POST);
		$update = $this->conn->query("UPDATE `order_list` set `status` = 5 where id = '{$id}'");
		if($update){
			$resp['status'] = 'success';
			$resp['msg'] = " Order has been cancelled successfully.";
		}else{
			$resp['status'] = 'success';
			$resp['error'] = $this->conn->error;
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function update_status1(){
		extract($_POST);
		if ($_POST['status'] == 1) {
			$message = "Received Referal Bonus of $refpay, new account balance is $refbal";
			$message2 = "Deposit has been approved to your account";
			$message3 = "Deposit wasn't approved to your account";
			$update = $this->conn->query("UPDATE `pending_deposits` set `status` = '{$status}' where id = '{$id}'");
			$qry1 = $this->conn->query("UPDATE `cash_flow` set `status` = '{$status}' where trans_id = '{$trans}'");
			$qry2 = $this->conn->query("UPDATE `vendor_list` set `balance` = '{$bal}' where id = '{$user}'");
			$qry3 = $this->conn->query("UPDATE `vendor_list` set `balance` = '{$refbal}' where id = '{$ref}'");
			$qry4 = $this->conn->query("INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Ref Bonus', '$ref', '$refpay', '$bonusid', '1')");
			$qry5 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$ref', '$message')");
			$qry6 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user', '$message2')");
		}else{
			$update = $this->conn->query("UPDATE `pending_deposits` set `status` = '{$status}' where id = '{$id}'");
			$qry1 = $this->conn->query("UPDATE `cash_flow` set `status` = '{$status}' where trans_id = '{$trans}'");
			$qry2 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user', '$message3')");
		}

		if($update){
			$resp['status'] = 'success';
			$resp['msg'] = " Deposit Status has been updated successfully.";
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Deposit Status has failed to update.";
			$resp['error'] = $this->conn->error;
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function update_status2(){
		extract($_POST);
		if ($_POST['status'] == 5) {
			$message = "withdraw has been approved";
			$update = $this->conn->query("UPDATE `pending_withdraws` set `status` = '{$status}' where id = '{$id}'");
			$qry1 = $this->conn->query("UPDATE `cash_flow` set `status` = '{$status}' where trans_id = '{$trans}'");
			$qry2 = $this->conn->query("UPDATE `vendor_list` set `balance` = '{$bal}' where id = '{$user}'");
			$qry3 = $this->conn->query("INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Rebound', '$user', '$refpay', '$bonusid', '1')");
			$qry4 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user_id', '$message')");
		}else{
			$message = "withdraw failed";
			$update = $this->conn->query("UPDATE `pending_withdraws` set `status` = '{$status}' where id = '{$id}'");
			$qry1 = $this->conn->query("UPDATE `cash_flow` set `status` = '{$status}' where trans_id = '{$trans}'");
			$qry4 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user', '$message')");
		}
		if($update){
			$resp['status'] = 'success';
			$resp['msg'] = " Withdraw Status has been updated successfully.";
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Withdraw Status has failed to update.";
			$resp['error'] = $this->conn->error;
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function add_payout(){
		extract($_POST);
			$message = "Earned profits of $botpay";
			$update = $this->conn->query("UPDATE `vendor_list` set `balance` = '{$bal}' where id = '{$user}'");
			$qry1 = $this->conn->query("INSERT INTO cash_flow (action, from_id, amount, trans_id, status) VALUES ('Bot Profits', '$user', '$botpay', '$trans_id', '1')");
			$qry2 = $this->conn->query("INSERT INTO notification_list (to_id, content) VALUES ('$user', '$message')");

		if($update){
			$resp['status'] = 'success';
			$resp['msg'] = " Payout successful.";
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Withdraw Status has failed to update.";
			$resp['error'] = $this->conn->error;
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$sysset = new SystemSettings();
switch ($action) {
	case 'save_shop_type':
		echo $Master->save_shop_type();
	break;
	case 'withdraw_savings':
		echo $Master->withdraw_savings();
	break;
	case 'add_savings':
		echo $Master->add_savings();
	break;
	case 'add_tradings':
		echo $Master->add_tradings();
	break;
	case 'buy_bot':
		echo $Master->buy_bot();
	break;
	case 'make_withdraw':
		echo $Master->make_withdraw();
	break;
	case 'add_deposit':
		echo $Master->add_deposit();
	break;
	case 'jazz1':
		echo $Master->jazz1();
	break;
	case 'delete_shop_type':
		echo $Master->delete_shop_type();
	break;
	case 'save_category':
		echo $Master->save_category();
	break;
	case 'delete_category':
		echo $Master->delete_category();
	break;
	case 'get_messages()':
		echo $Master->get_messages();
	break;
	case 'save_product':
		echo $Master->save_product();
	break;
	case 'delete_product':
		echo $Master->delete_product();
	break;
	case 'add_to_cart':
		echo $Master->add_to_cart();
	break;
	case 'update_cart_qty':
		echo $Master->update_cart_qty();
	break;
	case 'delete_cart':
		echo $Master->delete_cart();
	break;
	case 'reset_client_password':
		echo $Master->reset_client_password();
	break;
	case 'check_reset_code':
		echo $Master->check_reset_code();
	break;
	case 'place_order':
		echo $Master->place_order();
	break;
	case 'add_payout':
		echo $Master->add_payout();
	break;
	case 'cancel_order':
		echo $Master->cancel_order();
	break;
	case 'update_status1':
		echo $Master->update_status1();
	break;
	case 'update_status2':
		echo $Master->update_status2();
	break;
	default:
		// echo $sysset->index();
		break;
}