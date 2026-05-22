<style type="text/css">
	@media only screen and (max-width: 800px) {
    
    /* Force table to not be like tables anymore */
	#no-more-tables table, 
	#no-more-tables thead, 
	#no-more-tables tbody, 
	#no-more-tables th, 
	#no-more-tables td, 
	#no-more-tables tr { 
		display: block; 
	}
 
	/* Hide table headers (but not display: none;, for accessibility) */
	#no-more-tables thead tr { 
		position: absolute;
		top: -9999px;
		left: -9999px;
	}
 
	#no-more-tables tr { border: 1px solid #ccc; }
 
	#no-more-tables td { 
		/* Behave  like a "row" */
		border: none;
		border-bottom: 1px solid #eee; 
		position: relative;
		padding-left: 50%; 
		white-space: normal;
		text-align:left;
	}
 
	#no-more-tables td:before { 
		/* Now like a table header */
		position: absolute;
		/* Top/left values mimic padding */
		top: 6px;
		left: 6px;
		width: 45%; 
		padding-right: 10px; 
		white-space: nowrap;
		text-align:left;
		font-weight: bold;
	}
 
	/*
	Label the data
	*/
	#no-more-tables td:before { content: attr(data-title); }
}




.sectionValue{
		background:#e2e2e2;
		padding:1px 10px;
		margin: 0px 2px;
		border-radius:5px;
		border:1px solid #999;
		display:inline-block;
		transition: box-shadow 160ms, background 160ms;
	}
	.sectionValue:hover{
		box-shadow:2px 2px 2px #999;
		background: #d6d6d6;
	}

	.cf th{
		font-size:14px;
	}
	.cf td{
		font-size:12px;
	}
.left_col{
  height:1000px;
}	
</style>


<div class="container">
              
              <!--Top Heading out of Row Class-->
              <h1 style="margin-top:65px;color:#7387a8">Sections for Log</h1>
              <hr/>
              <!--/Top Heading out of Row Class-->

          <div id="no-more-tables">
            <table class="table-bordered table-striped table-condensed cf" width="100%" style="background:#fff;">
        		<thead>
        			<tr>
        				<th width="25%">Classes</th>
        				<th width="75%">Sections</th>
        			</tr>
        		</thead>
        		<tbody>
        			<tr ng-repeat="class in classData">
        				<td data-title="Class">
        					<a href="#/teacherLogClassWise/{{class}}/all" title="Log for class {{class}} Section {{section}}">
        					<span class="sectionValue" style="width:60%">{{class}}</span>
        					</a>
    					</td>
        				<td data-title="Section" style="text-align:left">
        					
							<span ng-init="getSectionValue(class,$index)"></span>
							<span ng-repeat="section in classSectionData[$index]">
								<a href="#/teacherLogClassWise/{{class}}/{{section}}" title="Log for class {{class}} Section {{section}}">
									<span class="sectionValue">{{section}}</span>
								</a>
							</span>        					

        				</td>
        			</tr>
        		</tbody>
        	</table>
        </div>
    
</div>