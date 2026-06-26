<?php 
    echo "<div class='col-md-12'>
              <div class='box box-info'>
                <div class='box-header with-border'>
                  <h3 class='box-title'>Edit Modul Pengguna</h3>
                </div>
              <div class='box-body'>";
              $attributes = array('class'=>'form-horizontal','role'=>'form');
              echo form_open_multipart($this->uri->segment(1).'/edit_manajemenmodul',$attributes); 
          echo "<div class='col-md-12'>
                  <table class='table table-condensed table-bordered'>
                  <tbody>
                    <input type='hidden' name='id' value='$rows[id_modul]'>
                    <tr><th width='120px' scope='row'>Nama Modul</th>   <td><input type='text' class='form-control' name='a' value='$rows[nama_modul]' required></td></tr>
                    
                    <tr><th scope='row'>Link Read</th>              <td style='color:blue;'>".base_url()."administrator/ <input type='text' class='form-control' name='b' value='$rows[link]' style='width:50%; display:inline-block' required></td></tr>
                    <tr><th scope='row'>Link Create</th>            <td style='color:blue'>".base_url()."administrator/ <input type='text' class='form-control' name='b1' value='$rows[link_create]' style='width:50%; display:inline-block' required></td></tr>
                    <tr><th scope='row'>Link Edit</th>              <td style='color:blue'>".base_url()."administrator/ <input type='text' class='form-control' name='b2' value='$rows[link_edit]' style='width:50%; display:inline-block' required></td></tr>
                    <tr><th scope='row'>Link Delete</th>            <td style='color:blue'>".base_url()."administrator/ <input type='text' class='form-control' name='b3' value='$rows[link_delete]' style='width:50%; display:inline-block' required></td></tr>
                    
                    <tr><th scope='row'>Publikasi</th>                    <td>"; if ($rows['publish']=='Y'){ echo "<input type='radio' name='c' value='Y' checked> Ya &nbsp; <input type='radio' name='c' value='N'> Tidak"; }else{ echo "<input type='radio' name='c' value='Y'> Ya &nbsp; <input type='radio' name='c' value='N' checked> Tidak"; } echo "</td></tr>
                    <tr><th scope='row'>Aktif</th>                      <td>"; if ($rows['aktif']=='Y'){ echo "<input type='radio' name='d' value='Y' checked> Ya &nbsp; <input type='radio' name='d' value='N'> Tidak"; }else{ echo "<input type='radio' name='d' value='Y'> Ya &nbsp; <input type='radio' name='d' value='N' checked> Tidak"; } echo "</td></tr>
                    <tr><th scope='row'>Status</th>                     <td>"; if ($rows['status']=='admin'){ echo "<input type='radio' name='e' value='admin' checked> Admin &nbsp; <input type='radio' name='e' value='user'> Pengguna"; }else{ echo "<input type='radio' name='e' value='admin'> Admin &nbsp; <input type='radio' name='e' value='user' checked> Pengguna"; } echo "</td></tr>
                  </tbody>
                  </table>
                </div>
              
              <div class='box-footer'>
                    <button type='submit' name='submit' class='btn btn-info'>Perbarui</button>
                    <a href='".base_url().$this->uri->segment(1)."/manajemenmodul'><button type='button' class='btn btn-default pull-right'>Batal</button></a>
                    
                  </div>
            </div></div></div>";
            echo form_close();