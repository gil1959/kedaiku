<!-- Logo -->
<a href="#" class="logo">
    <!-- mini logo for sidebar mini 50x50 pixels -->
    <span class="logo-mini"></span>
    <!-- logo for regular state and mobile devices -->
    <span class="logo-lg"><b><?= config('title'); ?></b></span>
</a>
<!-- Header Navbar: style can be found in header.less -->
<nav class="navbar navbar-static-top" role="navigation">
    <!-- Sidebar toggle button-->
    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
    </a>
    <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
            <!-- User Account: style can be found in dropdown.less -->
            <?php 
            akses_crud($this->session->id_session,$this->uri->segment('2'));
         if ($this->session->level=='admin'){
          $pending_verif = $this->db->query("SELECT * FROM rb_konsumen a JOIN rb_konsumen_verifikasi b ON a.id_konsumen=b.id_konsumen where b.status_verifikasi='Pending Verification'")->num_rows();
          $penjualan = $this->db->query("SELECT * FROM rb_penjualan where proses!='4' AND proses!='x'")->num_rows();
          $konfirmasi = $this->db->query("SELECT b.* FROM `rb_konfirmasi_pembayaran_konsumen` a JOIN rb_penjualan_otomatis b ON a.kode_transaksi=b.kode_transaksi 
JOIN rb_penjualan c ON a.kode_transaksi=c.kode_transaksi where b.pembayaran is null
GROUP BY a.kode_transaksi")->num_rows();
          echo "<li><a href='".base_url()."administrator/konsumen?s=Pending%20Verification'><i class='fa fa-user'></i><span class='label label-danger'>$pending_verif</span></a></li>
                <li><a href='".base_url()."administrator/penjualan_konsumen'><i class='fa fa-shopping-cart'></i><span class='label label-success'>$penjualan</span></a></li>
                <li><a href='".base_url()."administrator/pembayaran_konsumen'><i class='fa fa-money'></i><span class='label label-info'>$konfirmasi</span></a></li>";
        //   $reseller = $this->model_app->view('rb_reseller')->num_rows();
        //   $orders = $this->model_app->view_where('rb_penjualan',array('status_pembeli'=>'konsumen'))->num_rows();
        //   echo "<li><a href='".base_url()."administrator/penjualan_konsumen'><i class='fa fa-shopping-cart'></i><span class='label label-danger'>$orders</span></a></li>
        //         <li><a href='".base_url()."administrator/reseller'><i class='fa fa fa-users'></i><span class='label label-success'>$reseller</span></a></li>";
         } 
      ?>
            <li><a target='_BLANK' href="<?php echo base_url(); ?>"><i class="fa fa-globe"></i> View Site</a></li>
            <li><a href="<?php echo base_url().$this->uri->segment(1); ?>/logout"><i
                        class="fa fa-power-off text-danger"></i> Logout</a></li>
        </ul>
    </div>
</nav>