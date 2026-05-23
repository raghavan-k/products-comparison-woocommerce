<button name="buttonsave" id="buttonsave"  onclick="showTemplateCategories(1)">click to save</button>
<button name="buttonsaveallvaluesname" id="buttonsavevalues" onclick="displayvaluestosave()">save values</button>
<select name="issuetype" id="issuetype">
  <option value="1" class="imagebacked" style="background-image: url(http://localhost/wordpress/wp-content/uploads/2019/05/photo-1507679799987-c73779587ccf.jpg); width:50px;" selected>
    Bug
  </option>
  <option value="2" class="imagebacked" style="background-image: url(http://localhost/wordpress/wp-content/uploads/2019/05/photo-1507679799987-c73779587ccf.jpg); width:50px;">
    New Feature
  </option>
  <option value="3" class="imagebacked" style="background-image: url(/images/icons/task.gif);">
    Task
  </option>
  <option value="4" class="imagebacked" style="background-image: url(/images/icons/improvement.gif);">
    Improvement
  </option>
</select>

<div class="drop-down">
    <select name="options">
        <option class="en" value="en" 
	   style="background-image:url('http://localhost/wordpress/wp-content/uploads/2019/05/photo-1507679799987-c73779587ccf.jpg'); width:50px;background-size:50px 50px;">English</option>
        <option class="fr" value="fr"
	   style="background-image:url('http://localhost/wordpress/wp-content/uploads/2019/05/photo-1507679799987-c73779587ccf.jpg'); width:50px;background-size:50px 50px;">French</option>
        <option class="nl" value="nl"
	   style="background-image:url('images/nl.png');">Nederlands</option>
    </select>
</div> 

<script type="text/javascript">
jQuery().ready(function() {  
/* Custom select design */    
jQuery('.drop-down').append('<div class="button"></div>');    
jQuery('.drop-down').append('<ul class="select-list"></ul>');    
jQuery('.drop-down select option').each(function() {  
var bg = jQuery(this).css('background-image');    
jQuery('.select-list').append('<li class="clsAnchor"><span value="' + jQuery(this).val() + '" class="' + jQuery(this).attr('class') + '" style=background-image:' + bg + '>' + jQuery(this).text() + '</span></li>');   
});    
jQuery('.drop-down .button').html('<span style=background-image:' + jQuery('.drop-down select').find(':selected').css('background-image') + '>' + jQuery('.drop-down select').find(':selected').text() + '</span>' + '<a href="javascript:void(0);" class="select-list-link">Arrow</a>');   
jQuery('.drop-down ul li').each(function() {   
if (jQuery(this).find('span').text() == jQuery('.drop-down select').find(':selected').text()) {  
jQuery(this).addClass('active');       
}      
});     
jQuery('.drop-down .select-list span').on('click', function()
{          
var dd_text = jQuery(this).text();  
var dd_img = jQuery(this).css('background-image'); 
var dd_val = jQuery(this).attr('value');   
jQuery('.drop-down .button').html('<span style=background-image:' + dd_img + '>' + dd_text + '</span>' + '<a href="javascript:void(0);" class="select-list-link">Arrow</a>');      
jQuery('.drop-down .select-list span').parent().removeClass('active');    
jQuery(this).parent().addClass('active');     
$('.drop-down select[name=options]').val( dd_val ); 
$('.drop-down .select-list li').slideUp();     
});       
jQuery('.drop-down .button').on('click','a.select-list-link', function()
{      
jQuery('.drop-down ul li').slideToggle();  
});     
/* End */       
});
</script>

<br>
<div id="txtHint"><b>Product info will be listed here...</b>
    <input id="prodId" name="prodId" type="hidden" value="xm234jq">
</div>
<script type="text/javascript"> window.alert("hello im an alert box")</script>

<p id="demo"></p>

