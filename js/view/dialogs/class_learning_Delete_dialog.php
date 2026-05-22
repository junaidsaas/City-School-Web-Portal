<link href="styles/dialog.css" rel="stylesheet" >
<style type="text/css">
	#confirmDialog{
		width:400px;
	}
</style>
<?php
	error_reporting(0);
	$id = $_GET['id'];
?>



	<md-toolbar>
      <div class="md-toolbar-tools" style="background:#504F4F">
        <h2>Delete Resource Record</h2>
        <span flex></span>
        <md-button class="md-icon-button" ng-click="cancel()" aria-label="Settings">
         <span class="glyphicon glyphicon-remove-sign"></span>
        </md-button>
      </div>
    </md-toolbar>

<div id="confirmDialog">
	Are your sure to delete this resource?
	<br/><br/>

		

		<?php
			echo "
				<md-button id=bt>
					<a href=config/class_learning_resource_delete.php?id=$id>
						Yes
					</a>
				</md-button>";
		?>
		<md-button id="bt" ng-click="cancel()">No</md-button>

</div>