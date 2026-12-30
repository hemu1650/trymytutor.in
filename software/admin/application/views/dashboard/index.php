<div id="contentholder">
  <section id="main-content">
        <section class="wrapper">
            <section>
                <div class="col-lg-4">
                    <!--work progress start-->
                    <section class="panel">
                        <div class="panel-body progress-panel">
                            <div class="task-progress">
                                <h1>Last 7 Days Lead Count</h1>
                            </div>
                        </div>
                        <table class="table table-hover " id="daywsie_lead">
                            <tbody>
                            <?php 
                            $ctr =1;
                            foreach ($lastsevendays as $status_name => $statuswiseinfo) { ?>
                                <tr class="alert alert-success">
                                    <td >
                                        <strong><?php echo ucwords(str_replace("_", " ", $status_name)); ?></strong>
                                    </td>
                                    <td>
                                         <strong>User1</strong>
                                    </td>
                                    <td>
                                         <strong>User2</strong>
                                    </td>
                                    <td>
                                         <strong>User3</strong>
                                    </td>
                                </tr>
                                <?php
                                foreach ($statuswiseinfo as $date => $datewise) { ?>
                                    <tr>
                                        <td>
                                            <?php echo $date; ?>
                                        </td>
                                    <?php 
                                            for($i =1; $i <=3 ; $i++) { ?>
                                             <td>
                                                <?php 
                                                    if(isset($datewise['user'.$i])) 
                                                        echo $datewise['user'.$i];
                                                    else 
                                                        echo "0"; ?>
                                            </td>
                                    <?php 
                                    } ?>
                                    </tr>
                                    <?php
                                }
                            } ?>
                            </tbody>
                        </table>
                    </section>
                    <!--work progress end-->
                </div>
                <div class="col-lg-4">
                    <!--work progress start-->
                    <section class="panel">
                        <div class="panel-body progress-panel">
                            <div class="task-progress">
                                <h1>Last 4 Weeks Lead Count</h1>
                            </div>
                        </div>
                        <table class="table table-hover ">
                            <tbody>
                            <?php 
                            $ctr =1;
                            foreach ($lastfourweekleads as $status_name => $statuswiseinfo) { ?>
                                <tr class="alert alert-success">
                                    <td >
                                        <strong><?php echo ucwords(str_replace("_", " ", $status_name)); ?></strong>
                                    </td>
                                    <td>
                                         <strong>User1</strong>
                                    </td>
                                    <td>
                                         <strong>User2</strong>
                                    </td>
                                    <td>
                                         <strong>User3</strong>
                                    </td>
                                </tr>
                                <?php
                                foreach ($statuswiseinfo as $date => $datewise) { ?>
                                    <tr>
                                        <td>
                                            <?php // echo $last_4week_array[$date]; ?>
                                        </td>
                                    <?php 
                                            for($i =1; $i <=3 ; $i++) { ?>
                                             <td>
                                                <?php 
                                                    if(isset($datewise['user'.$i])) 
                                                        echo $datewise['user'.$i];
                                                    else 
                                                        echo "0"; ?>
                                            </td>
                                    <?php 
                                    } ?>
                                    </tr>
                                    <?php
                                }
                            } ?>
                            </tbody>
                        </table>
                    </section>
                    <!--work progress end-->
                </div>
                <div class="col-lg-4">
                    <!--work progress start-->
                    <section class="panel">
                        <div class="panel-body progress-panel">
                            <div class="task-progress">
                                <h1>Last 12 Month Lead Count</h1>
                                <p>All</p>
                            </div>
                            <div class="task-option">
                               <select class="styled " >
                                     <option>All</option>
                                    <option>User1</option>
                                </select>
                            </div>
                        </div>
                        <table class="table table-hover ">
                            <tbody>
                            <?php 
                            $ctr =1;
                            foreach ($lasttwelvemonths as $status_name => $statuswiseinfo) { ?>
                                <tr class="alert alert-success">
                                    <td >
                                        <strong><?php echo ucwords(str_replace("_", " ", $status_name)); ?></strong>
                                    </td>
                                    <td>
                                         <strong>User1</strong>
                                    </td>
                                    <td>
                                         <strong>User2</strong>
                                    </td>
                                    <td>
                                         <strong>User3</strong>
                                    </td>
                                </tr>
                                <?php
                                foreach ($statuswiseinfo as $date => $datewise) { ?>
                                    <tr>
                                        <td>
                                            <?php echo $date; ?>
                                        </td>
                                    <?php 
                                            for($i =1; $i <=3 ; $i++) { ?>
                                             <td>
                                                <?php 
                                                    if(isset($datewise['user'.$i])) 
                                                        echo $datewise['user'.$i];
                                                    else 
                                                        echo "0"; ?>
                                            </td>
                                    <?php 
                                    } ?>
                                    </tr>
                                    <?php
                                }
                            } ?>
                            </tbody>
                        </table>
                    </section>
                    <!--work progress end-->
                </div>
                <div class="col-lg-4">
                    <section class="panel">
                        <div class="panel-body progress-panel">
                            <div class="task-progress">
                                <h1>Date Wise - Last 7 Days Lead Count</h1>
                            </div>
                        </div>
                        <table class="table table-hover " id="daywsie_lead">
                            <tbody>
                            <?php 
                            $ctr =1;
                            foreach ($datewiseconfirm_lead as $status_name => $statuswiseinfo) { ?>
                                <tr class="alert alert-success">
                                    <td >
                                        <strong><?php echo ucwords(str_replace("_", " ", $status_name)); ?></strong>
                                    </td>
                                    <td>
                                         <strong>User1</strong>
                                    </td>
                                    <td>
                                         <strong>User2</strong>
                                    </td>
                                    <td>
                                         <strong>User3</strong>
                                    </td>
                                </tr>
                                <?php
                                foreach ($statuswiseinfo as $date => $datewise) { ?>
                                    <tr>
                                        <td>
                                            <?php echo $date; ?>
                                        </td>
                                    <?php 
                                            for($i =1; $i <=3 ; $i++) { ?>
                                             <td>
                                                <?php 
                                                    if(isset($datewise['user'.$i])) 
                                                        echo $datewise['user'.$i];
                                                    else 
                                                        echo "0"; ?>
                                            </td>
                                    <?php 
                                    } ?>
                                    </tr>
                                    <?php
                                }
                            } ?>
                            </tbody>
                        </table>
                    </section>
                </div>
                <div class="col-lg-4">
                    <!--work progress start-->
                    <section class="panel">
                        <div class="panel-body progress-panel">
                            <div class="task-progress">
                                <h1>Date Wise - Last 4 Weeks Lead Count</h1>
                            </div>
                        </div>
                        <table class="table table-hover ">
                            <tbody>
                            <?php 
                            $ctr =1;
                            foreach ($datewiselast4week_lead as $status_name => $statuswiseinfo) { ?>
                                <tr class="alert alert-success">
                                    <td >
                                        <strong><?php echo ucwords(str_replace("_", " ", $status_name)); ?></strong>
                                    </td>
                                    <td>
                                         <strong>User1</strong>
                                    </td>
                                    <td>
                                         <strong>User2</strong>
                                    </td>
                                    <td>
                                         <strong>User3</strong>
                                    </td>
                                </tr>
                                <?php
                                foreach ($statuswiseinfo as $date => $datewise) { ?>
                                    <tr>
                                        <td>
                                            <?php // echo $last_4week_array[$date]; ?>
                                        </td>
                                    <?php 
                                            for($i =1; $i <=3 ; $i++) { ?>
                                             <td>
                                                <?php 
                                                    if(isset($datewise['user'.$i])) 
                                                        echo $datewise['user'.$i];
                                                    else 
                                                        echo "0"; ?>
                                            </td>
                                    <?php 
                                    } ?>
                                    </tr>
                                    <?php
                                }
                            } ?>
                            </tbody>
                        </table>
                    </section>
                    <!--work progress end-->
                </div>
                <div class="col-lg-4">
                    <!--Date wise last 12 month and next 2 days lead count-->
                    <section class="panel">
                        <div class="panel-body progress-panel">
                            <div class="task-progress">
                                <h1>Date Wise - 12 Month Lead Count</h1>
                                <p>All</p>
                            </div>
                            <div class="task-option">
                               <select class="styled " >
                                     <option>All</option>
                                    <option>User1</option>
                                </select>
                            </div>
                        </div>
                        <table class="table table-hover ">
                            <tbody>
                            <?php 
                            $ctr =1;
                            foreach ($datewsielas12month_leads as $status_name => $statuswiseinfo) { ?>
                                <tr class="alert alert-success">
                                    <td >
                                        <strong><?php echo ucwords(str_replace("_", " ", $status_name)); ?></strong>
                                    </td>
                                    <td>
                                         <strong>User1</strong>
                                    </td>
                                    <td>
                                         <strong>User2</strong>
                                    </td>
                                    <td>
                                         <strong>User3</strong>
                                    </td>
                                </tr>
                                <?php
                                foreach ($statuswiseinfo as $date => $datewise) { ?>
                                    <tr>
                                        <td>
                                            <?php echo $date; ?>
                                        </td>
                                    <?php 
                                            for($i =1; $i <=3 ; $i++) { ?>
                                             <td>
                                                <?php 
                                                    if(isset($datewise['user'.$i])) 
                                                        echo $datewise['user'.$i];
                                                    else 
                                                        echo "0"; ?>
                                            </td>
                                    <?php 
                                    } ?>
                                    </tr>
                                    <?php
                                }
                            } ?>
                            </tbody>
                        </table>
                    </section>
                    <!--work progress end-->
                </div>
                <div class="col-lg-4">
                    <!--work progress start-->
                    <section class="panel">
                        <div class="panel-body progress-panel">
                            <div class="task-progress">
                                <h1>Sourcewise Lead Count</h1>
                            </div>
                        </div>
                        <table class="table table-hover " id="daywsie_lead">
                            <tbody>
                            <?php 
                            $ctr =1;
                            foreach ($sourcewise_lead as $source => $value) { ?>
                                <tr >
                                    <td>
                                         <strong><?php echo $source; ?></strong>
                                    </td>
                                    <td>
                                        <?php echo $value; ?>
                                    </td>
                                </tr>
                            <?php    
                            } ?>
                            </tbody>
                        </table>
                    </section>
                    <!--work progress end-->
                </div>
                <div class="col-lg-4">
                    <!--work progress start-->
                    <section class="panel">
                        <div class="panel-body progress-panel">
                            <div class="task-progress">
                                <h1>Other Sourcewise Lead Count</h1>
                            </div>
                        </div>
                        <table class="table table-hover " id="daywsie_lead">
                            <tbody>
                            <?php 
                            $ctr =1;
                            foreach ($othersourcewise_lead as $info ) { ?>
                                <tr >
                                    <td>
                                         <strong><?php echo $info['other_refrence']; ?></strong>
                                    </td>
                                    <td>
                                        <?php echo $info['lead_cnt']; ?>
                                    </td>
                                </tr>
                            <?php    
                            } ?>
                            </tbody>
                        </table>
                    </section>
                    <!--work progress end-->
                </div>
                
            </section>
        </section>
    </section>
</div>
<script type="text/javascript">
    function daywise_userwise_result(obj){
        var username = $(obj).val();
        $.ajax({
            type: "GET",
            url: getBaseUrl()+"dashboard/getDaywiseUserWiseList/"+username,
            success: function(data){
                var html_data = "";
                ctr =1;
                var final = jQuery.parseJSON(data);
                $.each(final, function(key1,item) {
                    html_data += "<tr><td>"+ctr+"</td>";
                    html_data +="<td>"+item.lead_date+"</td>"
                    html_data +="<td><span class='badge bg-important'>"+item.lead_count+"</span></td></tr>";
                    ctr++;
                });
                $("#daywise_user_name").text(username);
                $("#daywsie_lead").html(html_data);
            }
        });
    }
</script>