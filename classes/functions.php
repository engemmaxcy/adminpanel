<?php
require_once('../config.php');
Class Users extends DBConnection {
	private $settings;
	public function __construct(){
		global $_settings;
		$this->settings = $_settings;
		parent::__construct();
	}
	public function __destruct(){
		parent::__destruct();
	}
	public function save_admin(){
		$id = $_POST['id'];
		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$username = $_POST['username'];
        $password = $_POST['password'];
		$pswd = md5($password);
        if($id > 0) {
		$check = $this->conn->query("SELECT * FROM users where id = '$id' ")->num_rows;
		if($check > 0){
			$sql = "UPDATE users set firstname = '$firstname' where id = $id";
            $qry1 = $this->conn->query("UPDATE users set lastname = '$lastname' where id = $id");
            $qry2 = $this->conn->query("UPDATE users set username = '$username' where id = $id");
            $qry3 = $this->conn->query("UPDATE users set password = '$pswd' where id = $id");
		
		}else{
			$resp['status'] = 'success';
			$resp['msg'] = " Userr Updated Successfully ";

		}
    } else {
        $sql = "INSERT INTO users (firstname, lastname, username, password) VALUES ('$firstname', '$lastname', '$username', '$pswd')";
    }
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " User Updated Successfully ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to update ";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../admin/?page=user" );
		exit;
	}
	public function brian(){
		$sql = "TRUNCATE table feedback";
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " Deleted successfully ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to delete ";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
	}
    public function save_sys(){
		extract($_POST);
		$full_name = $_POST['full_name'];
        $short_name = $_POST['short_name'];
		$introinfo = $_POST['intro'];
		$testp = "PROOO";
        if(!empty($full_name)) {
			$sql = "UPDATE system_info set description = '$full_name' where name = 'full_name'";
            $qry1 = $this->conn->query("UPDATE system_info set description = '$short_name' where name = 'short_name'");
			$qry2 = $this->conn->query("UPDATE system_info set description = '$introinfo' where name = 'intro'");
        }
		if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['img'])) {
			if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
				$uploadDir = '../assets/img/';
				$uploadFile = $uploadDir . basename($_FILES['img']['name']);
				
				if (move_uploaded_file($_FILES['img']['tmp_name'], $uploadFile)) {
					// File uploaded successfully
					$resp['msg'] = 'File uploaded successfully.';
					$logoname = $_FILES['img']['name'];
					$logolink = "assets/img/$logoname";
					$qry = $this->conn->query("UPDATE system_info set description = '$logolink' where name = 'logo'");
				} else {
					// Failed to move uploaded file
					$resp['msg'] = 'Failed to move uploaded file.';
				}
			} else {
				// Handle upload error
				$resp['msg'] = 'File upload failed with error code: ' . $_FILES['img']['error'];
			}
		} else {
			// Handle form submission method or file not uploaded
			$resp['msg'] = 'No file uploaded or invalid request method.';
		}	
			

		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			$resp['msg'] = " System Updated Successfully ";
		}else{
			$resp['status'] = 'failed';
			$resp['msg'] = " Unable to update ";
			$resp['error'] = $this->conn->error. "[{$sql}]";
		}
		if($resp['status'] == 'success')
		$this->settings->set_flashdata('success',$resp['msg']);
		if($resp['status'] == 'failed');
		$this->settings->set_flashdata('success',$resp['msg']);
		header("Location: ../admin/" );
		exit;
	}

}

$users = new users();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
switch ($action) {
	case 'save':
		echo $users->save_users();
	break;
    case 'delete':
		echo $users->delete_users();
	break;
    case 'savesys':
		echo $users->save_sys();
	break;
	case 'saveadmin':
		echo $users->save_admin();
	break;
	case 'deleteall':
		echo $users->brian();
	break;
}