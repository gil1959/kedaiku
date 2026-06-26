

<div class="ps-page--single">
    <div class="ps-breadcrumb">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li><a href="#">Donasi</a></li>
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
                        $attributes = array('id' => 'formku');
                        echo form_open_multipart('members/donasi',$attributes); 
                        
                            echo $this->session->flashdata('message'); 
                                 $this->session->unset_userdata('message');

                                  echo"<div class='form-group row' style='margin-bottom:10px'>
                                          <label class='col-sm-3 col-form-label' style='margin-bottom:1px'> Judul</b></label>
                                            <div class='col-sm-9'>
                                              <input type='text' class='form-control' name='judul' required>
                                            </div>
                                          </div>
                                          
                                          <div class='form-group row' style='margin-bottom:10px'>
                                          <label class='col-sm-3 col-form-label' style='margin-bottom:1px'> Kategori</b></label>
                                            <div class='col-sm-9'>
                                              <select class='form-control' name='id_donasi_kategori' required>
                                              <option value='' selected>- Pilih -</option>";
                                              $ds_donasi = $this->db->query("SELECT * FROM ds_donasi_kategori ORDER BY id_donasi_kategori ASC");
                                              foreach ($ds_donasi->result_array() as $row) {
                                                echo "<option value='$row[id_donasi_kategori]'>$row[nama_donasi]</option>";
                                              }
                                                echo "</select>
                                            </div>
                                          </div>
                                          
                                          <div class='form-group row' style='margin-bottom:10px'>
                                          <label class='col-sm-3 col-form-label' style='margin-bottom:1px'> Deskripsi</b></label>
                                            <div class='col-sm-9'>
                                              <textarea class='form-control' name='deskripsi' style='height:200px' required></textarea>
                                            </div>
                                          </div>
                                          
                                          <div class='form-group row' style='margin-bottom:10px'>
                                          <label class='col-sm-3 col-form-label' style='margin-bottom:1px'> Target Dana</b></label>
                                            <div class='col-sm-9'>
                                              <input type='text' class='form-control formatNumber' name='target_dana' required>
                                            </div>
                                          </div>
                                          
                                          <div class='form-group row' style='margin-bottom:10px'>
                                          <label class='col-sm-3 col-form-label' style='margin-bottom:1px'> Berakhir</b></label>
                                            <div class='col-sm-9'>
                                              <input type='date' class='form-control' name='akhir_periode' required>
                                            </div>
                                          </div>
                                          
                                          <div class='form-group row' style='margin-bottom:10px'>
                                          <label class='col-sm-3 col-form-label' style='margin-bottom:1px'> Alamat</b></label>
                                            <div class='col-sm-9'>
                                              <textarea class='form-control' name='alamat' style='height:100px' required></textarea>
                                            </div>
                                          </div>
                                          
                                          <div class='form-group row' style='margin-bottom:10px'>
                                          <label class='col-sm-3 col-form-label' style='margin-bottom:1px'> Foto</b></label>
                                            <div class='col-sm-9'>
                                              <input type='file' class='form-control' name='lampiran'>
                                            </div>
                                          </div>";

                                  echo "<button type='submit' name='galangdana' class='mt-3 ps-btn spinnerButton'><center><i class='icon-pen'></i> Kirimkan</center></button>
                                        <a href='".base_url()."members/donasi' class='ps-btn ps-btn--outline' style='border:1px solid; padding:9px 20px;'>Batalkan</a>";
                        
                                  echo form_close();
                        ?>
                    </figure>
                </div>
              
            </div>
        </div>
    </div>
</div>







