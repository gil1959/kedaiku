<?php 
    echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Tambah Penarikan Dana via Xendit</h3>
                </div>
              <div class='box-body'>";
              $attributes = array('class'=>'form-horizontal','role'=>'form');
              echo form_open_multipart('administrator/tambah_xendit',$attributes); 
          echo "<div class='col-md-12'>
                  <table class='table table-condensed table-bordered'>
                  <tbody>
                    <input type='hidden' name='id' value=''>
                    <tr><th width='120px' scope='row'>Saldo</th>    <td><input type='text' class='form-control' style='color:green; font-weight:bold; height: 30px; padding: 1px 12px; font-size:18px' value='".rupiah(xendit_saldo())."' disabled></td></tr>
                    <tr><th width='120px' scope='row'>Nominal</th>    <td><input type='text' class='form-control formatNumber' name='amount' required></td></tr>
                    <tr><th scope='row'>Bank</th>   <td><select name='bank_code' class='form-control' required>
                                        <option value='' selected>- Pilih -</option>";
                                        $bank_code = $this->db->query("SELECT * FROM rb_bank ORDER BY code ASC");
                                        foreach ($bank_code->result_array() as $row){
                                            echo "<option value='$row[code]'>$row[nama_bank]</option>";
                                        }
                    echo "</select></td></tr>
                    <tr><th scope='row'>Atas Nama</th>                   <td><input type='text' class='form-control' name='account_holder_name' required></td></tr>
                    <tr><th scope='row'>No Rekening</th>                   <td><input type='text' class='form-control' name='account_number' required></td></tr>
                    <tr><th scope='row'>Catatan</th>                   <td><input type='text' class='form-control' name='description'></td></tr>
                    <tr><th scope='row'>PIN</th>                   <td><input type='number' class='form-control' name='pin' onKeyPress=\"if(this.value.length==6) return false;\" placeholder='******' autocomplete='off' onkeyup=\"nospaces(this)\"></td></tr>
                  </tbody>
                  </table>
                </div>
              </div>
              <div class='box-footer'>
                    <button type='submit' name='submit' class='btn btn-info'>Kirimkan Permintaan</button>
                    <a href='#' onclick=\"window.history.go(-1); return false;\"><button type='button' class='btn btn-default pull-right'>Cancel</button></a>
                    
                  </div>
            </div>";
