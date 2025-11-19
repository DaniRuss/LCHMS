<div class="row">
     <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
               <div class="inner">
                    <h3>
                         <sup style="font-size: 21px">
                              <?php
                              $user = $_SESSION['kpadminserssession'];
                              $query1 = mysqli_query($dbcon, "select * from assetusers where asstusername='$user'");
                              $rec1 = mysqli_fetch_array($query1);
                              $ulist = $rec1['AssetUList'];
                              $name = $rec1['AssetUName'];
                              $po = $rec1['position'];
                              $orgid = $rec1['org'];
                              $add1 = mysqli_query($dbcon, "SELECT count(AssetUList) as AssetUList from assetusers where org = '$orgid' and userroletype = 'card'");
                              while ($rows1 = mysqli_fetch_array($add1)) {
                                   $mark1 = $rows1['AssetUList'];
                              }
                              echo number_format($mark1);
                              ?>&nbsp;&nbsp;

                         </sup>
                    </h3>
                    <p>
                         CARD ROOM
                    </p>
               </div>
               <div class="icon">
                    <i class="ion ion-person"></i>
               </div>
               <a href="#" class="small-box-footer">
                    more <i class="fa fa-arrow-circle-right"></i>
               </a>
          </div>
     </div><!-- ./col -->
     <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-light-green">
               <div class="inner">
                    <h3>
                         <sup style="font-size: 21px">
                              <?php
                              $add1 = mysqli_query($dbcon, "SELECT count(AssetUList) as AssetUList from assetusers where org = '$orgid' and userroletype = 'triage'");
                              while ($rows1 = mysqli_fetch_array($add1)) {
                                   $mark1 = $rows1['AssetUList'];
                              }
                              echo number_format($mark1);
                              ?>&nbsp;&nbsp;
                         </sup>
                    </h3>
                    <p>
                         TRIAGE
                    </p>
               </div>
               <div class="icon">
                    <i class="ion ion-person"></i>
               </div>
               <a href="#" class="small-box-footer">
                    More <i class="fa fa-arrow-circle-right"></i>
               </a>
          </div>
     </div><!-- ./col -->
     <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-light-blue">
               <div class="inner">
                    <h3>
                         <sup style="font-size: 21px">
                              <?php
                              $add1 = mysqli_query($dbcon, "SELECT count(AssetUList) as AssetUList from assetusers where org = '$orgid' and userroletype = 'pharmacy'");
                              while ($rows1 = mysqli_fetch_array($add1)) {
                                   $mark1 = $rows1['AssetUList'];
                              }
                              echo number_format($mark1);
                              ?>&nbsp;&nbsp;
                         </sup>
                    </h3>
                    <p>
                         PHARMACIST
                    </p>
               </div>
               <div class="icon">
                    <i class="ion ion-person"></i>
               </div>
               <a href="#" class="small-box-footer">
                    More <i class="fa fa-arrow-circle-right"></i>
               </a>
          </div>
     </div><!-- ./col -->
     <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-gray">
               <div class="inner">
                    <h3>
                         <sup style="font-size: 21px">
                              <?php
                              $add1 = mysqli_query($dbcon, "SELECT count(AssetUList) as AssetUList from assetusers where org = '$orgid' and userroletype = 'clinicuser'");
                              while ($rows1 = mysqli_fetch_array($add1)) {
                                   $mark1 = $rows1['AssetUList'];
                              }
                              echo number_format($mark1);
                              ?>&nbsp;&nbsp;
                         </sup>
                    </h3>
                    <p>
                         Emergency and Opd
                    </p>
               </div>
               <div class="icon">
                    <i class="ion ion-person"></i>
               </div>
               <a href="#" class="small-box-footer">
                    more <i class="fa fa-arrow-circle-right"></i>
               </a>
          </div>
     </div><!-- ./col -->
     <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-olive">
               <div class="inner">
                    <h3>
                         <sup style="font-size: 21px">
                              <?php
                              $add1 = mysqli_query($dbcon, "SELECT count(AssetUList) as AssetUList from assetusers where org = '$orgid' and userroletype = 'labratory'");
                              while ($rows1 = mysqli_fetch_array($add1)) {
                                   $mark1 = $rows1['AssetUList'];
                              }
                              echo number_format($mark1);
                              ?>&nbsp;&nbsp;
                         </sup>
                    </h3>
                    <p>
                         Labratoriest
                    </p>
               </div>
               <div class="icon">
                    <i class="ion ion-person"></i>
               </div>
               <a href="#" class="small-box-footer">
                    more <i class="fa fa-arrow-circle-right"></i>
               </a>
          </div>
     </div><!-- ./col -->



</div><!-- /.row -->