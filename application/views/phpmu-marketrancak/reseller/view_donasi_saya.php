

<div class="ps-page--single">
    <div class="ps-breadcrumb">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li><a href="#">Members</a></li>
                <li><?= $title ?></li>
            </ul>
        </div>
    </div>
</div>
<div class="ps-vendor-dashboard pro" style='margin-top:10px'>
    <div class="container">
        <div class="ps-section__content">
            <?php include "menu-members.php"; ?>
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12 ">
                    <?php
                      include "sidebar-members.php";
                    ?><div style='clear:both'><br></div>
                </div>

                <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12 ">
                    <figure class="ps-block--vendor-status biodata">
                        <?php 
                        echo $this->session->flashdata('message'); 
                              $this->session->unset_userdata('message');

                              echo "<div class='btn-group btn-block mb-3' role='group'>
                                        <a class='btn btn-default font-weight-bold rounded-0 font-weight-bold' style='font-size:12px; padding: 10px 20px; background:#f4f4f4; border-right: 2px solid #fff;' href='".base_url()."members/donasi'><span class='fa fa-home'></span> Dashboard Donasi</a>
                                        <a class='btn btn-default font-weight-bold rounded-0 font-weight-bold' style='font-size:12px; padding: 10px 20px; background:#f4f4f4; border-left: 2px solid #fff;' href='".base_url()."members/donasi?galangdana'><span class='fa fa-plus'></span> Galang Dana</a>
                                    </div>";


                              if ($donasi->num_rows()>=1){
                                echo "<p style='font-size:17px'><b>Data Donasi Saya</b></p>";
                                foreach ($donasi->result_array() as $row) {
                                  $donasi_terkumpul = $this->db->query("SELECT sum(nominal_donasi) as total FROM ds_donasi_masuk where id_donasi='$row[id_donasi]' AND status_donasi='Dibayar'")->row_array();
                                  echo "<a class='url-surat' href='".base_url()."members/donasi?id=$row[id_donasi]'>
                                          <div class='col-sm mb-3' style='border:1px solid #e3e3e3; padding:5px 10px; border-left:5px solid ".($row['color']!=''?$row['color']:'#959595')."'>
                                          <p><span style='background:".($row['color']!=''?$row['color']:'#959595')."' class='badge badge-secondary'>$row[nama_donasi]</span></p>
                                          <dl>
                                            <dt>$row[judul]</dt>
                                            <dd><small>Terkumpul <span class='text-danger'>Rp.".rupiah($donasi_terkumpul['total'])."</span>, ".berakhir($row['akhir_periode'],2)."</small></dd>
                                          </dl>
                                          </div>
                                        </a>
                                          <div style='clear:both'></div>";
                                }
                              }
                        ?>
                    </figure>
                </div>
              
            </div>
        </div>
    </div>
</div>



