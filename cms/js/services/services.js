ang_mod.service("functionService", function($http){

		var self = this;
		/*-------------------------------------------------------------------*/
	   //Function for Skill, getting text and return Array
	   this.skillTextToArray = function(textValue){
			//Removing Double quotes from values
			var skills = textValue.replace(/['"]+/g, '');
			//Getting Length of full text values
			var skillsLength = skills.length;
			//Removing first '[' from text
		   	var skillsFA = skills.slice(1,skillsLength);
		   	//Removing second ']' from text
		   	var skillsSA = skillsFA.slice(0,skillsLength-2);
		   	//Finally Convert text values into array saprated by comma(,)
			var skillsArray = skillsSA.split(',');   	

			if(skillsArray[0] == ""){return [];}else{return skillsArray;}
 	   }
 	   /*-------------------------------------------------------------------*/
 	   /*-------------------------------------------------------------------*/


 	   this.addMoreElement = function(array){
 	   		return array.push({});
 	   }

 	   this.removeElement = function(array,index){
 	   		array.splice(index,1);
 	   }





});