<?php include('db_connect.php');?>

<div class="container-fluid">
	
	<div class="col-lg-12">
		<div class="row">
			<!-- FORM Panel -->
			<div class="col-md-4">
			<form action="" id="manage-country-type">
				<div class="card">
					<div class="card-header">
						   Manage Country
				  	</div>
					<div class="card-body">
							<input type="hidden" name="id">
							<div class="form-group">
								<label class="control-label">Sender Country</label>
								<textarea name="sender_country" id="" cols="10" rows="1" class="form-control"></textarea>
							</div>
							<div class="form-group">
								<label class="control-label">Receiver Country</label>
								<textarea name="receiver_country" id="" cols="10" rows="1" class="form-control"></textarea>
							</div>
							<div class="form-group">
								<label class="control-label">Static Rate</label>
								<textarea name="static_rate" id="" cols="10" rows="1" class="form-control"></textarea>
							</div>
							<div class="form-group">
								<label class="control-label">Customised Rate</label>
								<textarea name="customised_rate" id="" cols="10" rows="1" class="form-control"></textarea>
							</div>
							 
							
							
							
					</div>
							
					<div class="card-footer">
						<div class="row">
							<div class="col-md-12">
								<button class="btn btn-sm btn-primary col-sm-3 offset-md-3"> Save</button>
								<button class="btn btn-sm btn-default col-sm-3" type="button" onclick="_reset()"> Cancel</button>
							</div>
						</div>
					</div>
				</div>
			</form>
			</div>
			<!-- FORM Panel -->

			<!-- Table Panel -->
			<div class="col-md-8">
				<div class="card">
					<div class="card-body">
						<table class="table table-bordered table-hover">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">Sender Country</th>
									<th class="text-center">Receiver Country</th>
									<th class="text-center">Static Rate</th>
									<th class="text-center">Customised Rate</th>
									<th class="text-center">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								$types = $conn->query("SELECT * FROM country order by id asc");
								while($row=$types->fetch_assoc()):
								?>
								<tr>
									<td class="text-center"><?php echo $i++ ?></td>
									
									<td class="">
										 <?php echo $row['sender_country'] ?> 
										  
									</td>
									<td class="">
										  
										<?php echo $row['receiver_country'] ?> 
										  
									</td>
									<td class="">
										  
										<?php echo $row['static_rate'] ?>
										  
									</td>
									<td class="">
										  
										 <?php echo $row['customised_rate'] ?>
									</td>
									<td class="text-center">
										<button class="btn btn-sm btn-primary edit_ltype" type="button" data-id="<?php echo $row['id'] ?>" data-sender_country="<?php echo $row['sender_country'] ?>" data-receiver_country="<?php echo $row['receiver_country'] ?>" data-static_rate="<?php echo $row['static_rate'] ?>" data-customised_rate="<?php echo $row['customised_rate'] ?>" >Edit</button>
										<button class="btn btn-sm btn-danger delete_ltype" type="button" data-id="<?php echo $row['id'] ?>">Delete</button>
										<?php if($row['status']==0){ ?>
										<button class="btn btn-sm btn-success active_ltype" type="button" data-id="<?php echo $row['id'] ?>" >Active</button>
										<?php } else { ?>
										<button class="btn btn-sm btn-danger deactive_ltype" type="button" data-id="<?php echo $row['id'] ?>" >Deactive</button>
										<?php } ?>
										 
									</td>
								</tr>
								<?php endwhile; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<!-- Table Panel -->
		</div>
	</div>	

</div>
<style>
	
	td{
		vertical-align: middle !important;
	}
	td p{
		margin: unset
	}
	img{
		max-width:100px;
		max-height: :150px;
	}
</style>
<script>
	function _reset(){
		$('[name="id"]').val('');
		$('#manage-country-type').get(0).reset();
	}
	
	$('#manage-country-type').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_country_type',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully added",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
				else if(resp==2){
					alert_toast("Data successfully updated",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	})
	$('.edit_ltype').click(function(){
		start_load()
		var cat = $('#manage-country-type')
		cat.get(0).reset()
		cat.find("[name='id']").val($(this).attr('data-id'))
		cat.find("[name='sender_country']").val($(this).attr('data-sender_country'))
		cat.find("[name='receiver_country']").val($(this).attr('data-receiver_country'))
		cat.find("[name='static_rate']").val($(this).attr('data-static_rate'))
		cat.find("[name='customised_rate']").val($(this).attr('data-customised_rate'))
		end_load()
	})
	$('.delete_ltype').click(function(){
		_conf("Are you sure to delete this Country Type?","delete_ltype",[$(this).attr('data-id')])
	})
	$('.deactive_ltype').click(function(){
		_conf("Are you sure to deactive Country Type?","deactive_ltype",[$(this).attr('data-id')])
	})
	$('.active_ltype').click(function(){
		_conf("Are you sure to active Country Type?","active_ltype",[$(this).attr('data-id')])
	})
	function displayImg(input,_this) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
        	$('#cimg').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}

 
	function delete_ltype($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_country-type',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
	
	function deactive_ltype($id){
		 
		start_load()
		$.ajax({
			url:'ajax.php?action=deactive_country-type',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully Deactivated",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
	function active_ltype($id){
		 
		start_load()
		$.ajax({
			url:'ajax.php?action=active_country-type',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully activated",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
</script>