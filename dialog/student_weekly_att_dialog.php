<style type="text/css">
	#confirmDialog{
		//width:2px;
	}
</style>



	<md-toolbar>
      <div class="md-toolbar-tools" style="background:#757575">
        <h2>Legend</h2>
        <span flex></span>
        <md-button class="md-icon-button" ng-click="cancel()" aria-label="Settings">
         <span class="glyphicon glyphicon-remove-sign"></span>
        </md-button>
      </div>
    </md-toolbar>

<div id="confirmDialog" style="padding:20px;">

	<table border="1" align="center" style="width:100%;">
		<tr>
			<td style="background:#00b050">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
			<td>&nbsp;Present</td>
		</tr>
		<tr>
			<td style="background:#c00000"></td>
			<td>&nbsp;Absent</td>
		</tr>
		<tr>
			<td style="background:orange"></td>
			<td>&nbsp;Exemption</td>
		</tr>
		<tr>
			<td style="background:yellow"></td>
			<td>&nbsp;Leave</td>
		</tr>
		<tr>
			<td style="background:#ffffcc"></td>
			<td>&nbsp;Weekly Holidays</td>
		</tr>		
	</table>


</div>