<style>
@media (max-width: 998px){
    #formku .img-thumbnail{
        width: 50px !important;
        float: left;
    }
    #formku .numberx{
        width: 80%;
        border: 0px;
    }
    #formku small center{
        text-align: left;
        display: inline;
        margin-left: 10px;
    }
}
</style>

<div class="ps-page--single">
    <div class="ps-breadcrumb">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li><a href="#">Members</a></li>
                <li>Pin</li>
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
                    $attributes = array('id' => 'formku');
                    echo form_open_multipart('members/pin',$attributes); 
                    include "sidebar-members.php";
                  ?><div style='clear:both'><br></div>
                </div>
                
                <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12 ">
                <?php 
                    echo $this->session->flashdata('message'); 
                    $this->session->unset_userdata('message');
                ?>
                    <div class="ps-block--vendor-status biodata">
                        <?php 
                            $idn = $this->db->query("SELECT * FROM identitas where id_identitas='1'")->row_array();
                            echo "<p class='d-none d-sm-block' style='font-size:17px'>Hai <b>$row[nama_lengkap]</b>, Mau ".(konsumen_data('pin',$this->session->id_konsumen)==''?'Buat':'Ganti')." PIN?</p><br>";
                            
                            if (konsumen_data('pin',$this->session->id_konsumen)!=''){
                                echo "<div class='form-group row' style='margin-bottom:5px'>
                                <label class='col-sm-3 col-form-label' style='margin-bottom:1px'>PIN Lama</b></label>
                                  <div class='col-sm-9'>
                                  <input type='number' name='pin_lama' class='form-control form-mini' onKeyPress=\"if(this.value.length==6) return false;\" placeholder='PIN Lama' autocomplete='off' onkeyup=\"nospaces(this)\">
                                  </div>
                                </div>";
                            }
                        
                            echo "<div class='form-group row' style='margin-bottom:5px'>
                            <label class='col-sm-3 col-form-label' style='margin-bottom:1px'>PIN Baru</b></label>
                              <div class='col-sm-9'>
                              <input type='number' name='pin' class='form-control form-mini' onKeyPress=\"if(this.value.length==6) return false;\" placeholder='PIN Baru' autocomplete='off' onkeyup=\"nospaces(this)\" required>
                              </div>
                            </div>
                            <div class='form-group row' style='margin-bottom:5px'>
                            <label class='col-sm-3 col-form-label' style='margin-bottom:1px'>Konf. PIN Baru</b></label>
                              <div class='col-sm-9'>
                              <input type='number' name='pinn' class='form-control form-mini' onKeyPress=\"if(this.value.length==6) return false;\" placeholder='Konfirmasi PIN baru' autocomplete='off' onkeyup=\"nospaces(this)\" required>
                              </div>
                            </div>
                            <div class='form-group row' style='margin-bottom:5px'>
                            <label class='col-sm-3 col-form-label' style='margin-bottom:1px'>Password</b></label>
                              <div class='col-sm-9'>
                              <input type='password' name='password' class='form-control form-mini' placeholder='**************' onkeyup=\"nospaces(this)\" required>
                              </div>
                            </div>

                            <button type='submit' name='submit' class='mt-3 ps-btn spinnerButton'><center><i class='icon-pen'></i> Simpan PIN</center></button>";
                            if (konsumen_data('pin',$this->session->id_konsumen)!=''){
                                echo " <a href='".base_url()."members/pin?lupa' class='ps-btn ps-btn--outline'>Lupa Pin?</a>";
                            }
                          echo "</div>";
                          echo form_close();
                        ?>
                    </figure>
                </div>
              
            </div>
        </div>
    </div>
</div>
