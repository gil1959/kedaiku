<div class="ps-page--single">
    <div class="ps-breadcrumb">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li><a href="#">Members</a></li>
                <li>Rekening Bank</li>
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
                      echo form_open_multipart('members/edit_rekening_bank',$attributes); 
                      echo "<input type='hidden' name='id' value='$rows[id_konsumen_detail]'>";
                      include "sidebar-members.php";
                    ?><div style='clear:both'><br></div>
                </div>

                <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12 ">
                    <figure class="ps-block--vendor-status biodata">
                        <?php 
                            $ex = explode(';', $rows['keterangan']);
                            echo "<p class='d-none d-sm-block' style='font-size:17px'>Hai <b>$row[nama_lengkap]</b>, selamat datang di halaman Biodata diri! <br>
                                                            Pastikan data profil sesuai dengan KTP untuk kemudahan dalam bertransaksi.</p><br>

                            <div class='form-group row' style='margin-bottom:5px'>
                            <label class='col-sm-2 col-form-label' style='margin-bottom:1px'>Nama Bank</b></label>
                              <div class='col-sm-10'>
                              <select class='form-control form-mini' id='multiple_select' required>";
                                    $bank = $this->db->query("SELECT * FROM rb_bank ORDER BY nama_bank ASC");
                                    foreach($bank->result_array() as $row){
                                        if ($ex[0]==$row['id_bank']){
                                            echo "<option value='$row[id_bank]' selected>$row[nama_bank]</option>";
                                        }else{
                                            echo "<option value='$row[id_bank]'>$row[nama_bank]</option>";
                                        }
                                    }
                                echo "</select>
                                <input type='hidden' name='a' value=''>
                              </div>
                            </div>

                            <div class='form-group row' style='margin-bottom:5px'>
                            <label class='col-sm-2 col-form-label' style='margin-bottom:1px'>No Rekening</b></label>
                              <div class='col-sm-10'>
                              <input type='text' name='b' class='form-control form-mini' value='$ex[1]'>
                              </div>
                            </div>
                            
                            <div class='form-group row' style='margin-bottom:5px'>
                            <label class='col-sm-2 col-form-label' style='margin-bottom:1px'>Atas Nama</b></label>
                              <div class='col-sm-10'>
                              <input type='text' name='c' class='form-control form-mini' value='$ex[2]'>
                              </div>
                            </div>

                            <button type='submit' name='submit' class='mt-3 ps-btn spinnerButton'><center><i class='icon-pen'></i> Simpan Perubahan</center></button>";
                        ?>
                    </figure>
                </div>
                    </form>
            </div>
        </div>
    </div>
</div>

<script>
$('document').ready(function(){
    $('#assign').click(function(){
    var ag = $('#multiple_select').val();
        $('[name="a"]').val(ag);
    });
});
</script>