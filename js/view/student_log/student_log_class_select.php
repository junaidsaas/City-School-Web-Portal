<style type="text/css">
	.schoolRow {
		width:90%;
		margin:60px auto;
		margin-bottom:-10px;
		border:1px solid #c8c8c8;
		border-radius: 3px
	}


	.schoolRow .schoolBox{
		border-bottom:1px solid #c8c8c8;

		padding:5px;
		background:#fbfbfb;
	}
	
	.sectionValue, .classValue{
		background:#e2e2e2;
		padding:5px 10px;
		margin: 0px 2px;
		border-radius:5px;
		border:1px solid #999;
		display:inline-block;
		transition: box-shadow 160ms, background 160ms;
	}
	.sectionValue:hover, .classValue:hover{
		box-shadow:2px 2px 2px #999;
		background: #d6d6d6;
	}

@media (max-width:500px) {
	.schoolRow{
		width:100%;
		margin:0px;

	}
}

</style>



<div class="schoolRow row">

		<!--Heading-->
		<div class="schoolBox col-md-2 col-sm-2 col-xs-12" style="background:#e9e9ea;">
			<b>Class</b>
		</div>
		<div class="schoolBox col-md-10 col-sm-10 col-xs-12" style="background:#e9e9ea;">
			<b>Section</b>
		</div>
		<!--Heading-->
	
		<!--Getting Class and Sections via ng-repeat-->
		<span ng-repeat="class in classData track by $index">
			<!--Classes-->
			<div class="schoolBox col-md-2 col-sm-2 col-xs-12">
				<a href="#student_log_class_wise/{{class}}/all" data-toggle="tooltip" data-placement="left" title="Log for class {{class}}">
					<span class="classValue">{{class}}</span>
				</a>
			</div>
			<!--Classes-->
			<!--Sections-->
			<div class="schoolBox col-md-10 col-sm-10 col-xs-12">
				<span ng-init="getSectionValue(class,$index)"></span>
				<span ng-repeat="section in classSectionData[$index]">
					<a href="#student_log_class_wise/{{class}}/{{section}}" data-toggle="tooltip" data-placement="left" title="Log for class {{class}} Section {{section}}">
						<span class="sectionValue">{{section}}</span>
					</a>
				</span>
			</div>
			<!--Sections-->
		</span>
		<!--/Getting Class and Sections via ng-repeat-->
	

</div>