<br clear="left">
<div id="wrapper">
    <section class="middle">
    <div class="innerbox" style="color:black;">
    	<aside class="innertop"></aside>
        <div class="inner-left">
		<form name="frm_add_pincode" method="post" action="add_pincode" >
			<label>Enter Area Name</label><input type="text" name="area_name"><br><br>
            <label>Enter pincode</label><input type="text" name="pincode"><br><br>
            <label>Select Zone</label><select name="zone">
                <option value="1">No Zone Applied</option>
                <option value="2">Central Delhi</option>
                <option value="3">East Delhi </option>
                <option value="4">North Delhi </option>
                <option value="5">South Delhi </option>
                <option value="6">West Delhi </option>
                <option value="7">North West Delhi </option>
            </select><br><br>
            <label>Select City</label><select name="city"><br><br>
                <option value="1">Delhi</option>
                <option value="2">Gurgaon</option>
                <option value="3">Faridabad</option>
                <option value="4">Noida</option>
                <option value="5">Ghaziabad</option>
            </select><br><br>
            <input type="submit" name="add_pincode" Value="Add Pincode">
		</form>
        </div>        
    </div>
    <aside class="innerbottom"></aside>
    </section>
</div>

<style>
tr.border_bottom td {
  border-bottom:1pt solid black;
}
</style>