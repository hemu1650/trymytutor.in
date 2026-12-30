<tr>
  <td class="dn"><input type="hidden" class="form-control small" name="total_education_detail[]" value="1"></td>
  <td><input type="text" class="form-control small" name="degree[]"></td>
  <td><input type="text" class="form-control small" name="specialization[]"></td>
  <td><input type="text" class="form-control small" name="university[]"></td>
  <td>
    <select class="form-control small" name="passout_year[]">
      <option value="0">Select</option>
      <option value="Pursuing">Pursuing</option>
      <?php for($i=date('Y') ; $i>1980 ; $i--){ ?>
        <option><?php echo $i; ?></option>
      <?php } ?>
    </select>
  </td>
  <td>
    <button class="btn btn-danger btn-x" onclick="$(this).parent().parent().remove();"><i class="fa fa-trash"></i></button>
  </td>  
</tr>
