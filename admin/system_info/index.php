
<?php 
    $qry = $conn->query("SELECT * FROM system_info");
	while($row = $qry->fetch_assoc()){
		$meta[$row['name']] = $row['description'];
	}

?>
<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>
<div class="card card-outline card-primary">
	<div class="card-body">
		<div class="container-fluid">
			<div id="msg"></div>
			<form action="../classes/functions.php?f=savesys" id="manage-sys" method="post" enctype="multipart/form-data">	
				<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
				<div class="form-group col-6">
					<label for="name">System Name</label>
					<input type="text" name="full_name" id="full_name" class="form-control" value="<?php echo isset($meta['full_name']) ? $meta['full_name']: '' ?>" required>
				</div>
				<div class="form-group col-6">
					<label for="name">System Short Name</label>
					<input type="text" name="short_name" id="short_name" class="form-control" value="<?php echo isset($meta['short_name']) ? $meta['short_name']: '' ?>" required>
				</div>
				<div class="form-group col-6">
					<label for="" class="control-label">System Icon</label>
					<div class="custom-file">
		              <input type="file" class="custom-file-input rounded-circle" id="img" name="img" onchange="displayImg(this,$(this))">
		              <label class="custom-file-label" for="img">Choose file</label>
		            </div>
				</div>
				<div class="form-group col-6 d-flex justify-content-center">
					<img src="<?php echo validate_image(isset($meta['logo']) ? $meta['logo'] :'') ?>" alt="" id="cimg" class="img-fluid img-thumbnail">
				</div>
			</form>
		</div>
	</div>
	<div class="card-footer">
			<div class="col-md-12">
				<div class="row">
					<button class="btn btn-sm btn-primary mr-2" form="manage-sys">Save</button>
					<a class="btn btn-sm btn-secondary" href="./?page=system_info">Cancel</a>
				</div>
			</div>
		</div>
</div>
<style>
	img#cimg{
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100% 100%;
	}
</style>
<script>
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script>