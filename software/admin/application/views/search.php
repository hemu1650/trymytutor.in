<div id="contentholder">
  <section id="main-content">
    <section class="wrapper">
      <div class="row">
        <div class="col-lg-12">
          <section class="panel">
            <header class="panel-heading" style="border-bottom:1px solid #808080;">
              Quick Mobile Number Search (Parents &amp; Tutors)
            </header>
            <div class="panel-body">
              <form id="frm_quick_mob_search" class="form-inline" onsubmit="return false;" style="margin-bottom:18px;">
                <div class="form-group" style="margin-right:10px;">
                  <label for="mob" style="margin-right:8px;">Mobile Number:</label>
                  <input type="text" class="form-control" id="mob" name="mob" placeholder="Enter Mobile Number (e.g. 9782631650)" style="width:300px;">
                </div>
                <button type="submit" class="btn btn-primary" id="search-btn">
                  <i class="icon-search"></i> Search
                </button>
                <span id="search_summary_badge" class="label label-info" style="margin-left:12px; display:none;"></span>
              </form>

              <div class="adv-table">
                <table class="table table-bordered table-striped table-hover" id="tbl_mobile_search">
                  <thead>
                    <tr>
                      <th style="width:120px;">Category</th>
                      <th>Name</th>
                      <th style="width:150px;">Mobile</th>
                      <th>Address / Area</th>
                      <th style="width:130px;">Action</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_mobile_search_body">
                    <tr>
                      <td colspan="5" class="text-center text-muted">Enter a mobile number above and click Search.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        </div>
      </div>
    </section>
  </section>
</div>

<script type="text/javascript">
$(document).ready(function(){
  $("#frm_quick_mob_search").submit(function(e){
    e.preventDefault();
    var mob = $.trim($('#mob').val());
    if (mob === '') {
      alert('Please enter a mobile number');
      $('#mob').focus();
      return false;
    }

    blockUI();
    $.ajax({
      dataType: 'json',
      type: "GET",
      url: getBaseUrl() + "Search/Search_Mob",
      data: { mob: mob },
      success: function(data) {
        unBlockUI();
        var tbody = $('#tbl_mobile_search_body');
        tbody.empty();

        var leads = (data && data.lead) ? data.lead : [];
        var tutors = (data && data.tutor) ? data.tutor : [];
        var total = leads.length + tutors.length;

        $('#search_summary_badge').text(total + ' result(s) found (' + leads.length + ' Parent/Lead, ' + tutors.length + ' Tutor)').show();

        if (total === 0) {
          tbody.append('<tr><td colspan="5" class="text-center text-muted">No matching Parents or Tutors found for "' + $('<div/>').text(mob).html() + '".</td></tr>');
          return;
        }

        for (var i = 0; i < leads.length; i++) {
          var l = leads[i];
          var leadUrl = getBaseUrl() + 'leads/index?search_mobile=' + encodeURIComponent(l.mobile || mob);
          var row = '<tr>' +
            '<td><span class="label label-primary">Parent / Lead</span></td>' +
            '<td><b>' + $('<div/>').text(l.lead_from || '-').html() + '</b></td>' +
            '<td>' + $('<div/>').text(l.mobile || '-').html() + '</td>' +
            '<td>' + $('<div/>').text(l.address || l.pincodes || '-').html() + '</td>' +
            '<td><a class="btn btn-xs btn-info" target="_blank" href="' + leadUrl + '"><i class="icon-external-link"></i> View Lead</a></td>' +
          '</tr>';
          tbody.append(row);
        }

        for (var j = 0; j < tutors.length; j++) {
          var t = tutors[j];
          var tutorUrl = getBaseUrl() + 'tutors/display_profile?id=' + encodeURIComponent(t.tutor_id);
          var row = '<tr>' +
            '<td><span class="label label-success">Tutor</span></td>' +
            '<td><b>' + $('<div/>').text(t.name || '-').html() + '</b></td>' +
            '<td>' + $('<div/>').text(t.mobile || '-').html() + '</td>' +
            '<td>' + $('<div/>').text(t.physical_address || t.area_name || '-').html() + '</td>' +
            '<td><a class="btn btn-xs btn-success" target="_blank" href="' + tutorUrl + '"><i class="icon-user"></i> View Profile</a></td>' +
          '</tr>';
          tbody.append(row);
        }
      },
      error: function() {
        unBlockUI();
        alert('Error searching mobile number.');
      }
    });
  });
});
</script>
