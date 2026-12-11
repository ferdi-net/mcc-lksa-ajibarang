<?php
$active_menu = isset($active_menu) ? $active_menu : '';
$query_pesan = $this->db->query("SELECT * FROM tbl_inbox WHERE inbox_status='1'");
$jum_pesan = $query_pesan->num_rows();
$query_comment = $this->db->query("SELECT * FROM tbl_komentar WHERE komentar_status='0'");
$jum_comment = $query_comment->num_rows();

$berita_menus = array('tulisan', 'add_tulisan', 'edit_tulisan', 'kategori');
$gallery_menus = array('album', 'galeri');
?>
<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">
    <!-- sidebar menu: : style can be found in sidebar.less -->
    <ul class="sidebar-menu">
      <li class="header">Menu Utama</li>

      <li class="<?php echo ($active_menu == 'dashboard') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/dashboard'); ?>">
          <i class="fa fa-home"></i> <span>Dashboard</span>
        </a>
      </li>

      <li class="<?php echo ($active_menu == 'anak_asuh') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/anak_asuh'); ?>">
          <i class="fa fa-users"></i> <span>Data Anak Asuh</span>
        </a>
      </li>

      <li class="<?php echo ($active_menu == 'assatidz') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/assatidz'); ?>">
          <i class="fa fa-graduation-cap"></i> <span>Data Dewan Assatidz</span>
        </a>
      </li>

      <li class="treeview <?php echo in_array($active_menu, $berita_menus) ? 'active' : ''; ?>">
        <a href="#">
          <i class="fa fa-newspaper-o"></i>
          <span>Berita &amp; Kegiatan</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li class="<?php echo ($active_menu == 'tulisan') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/tulisan'); ?>"><i class="fa fa-list"></i> List Berita</a>
          </li>
          <li class="<?php echo ($active_menu == 'add_tulisan') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/tulisan/add_tulisan'); ?>"><i class="fa fa-thumb-tack"></i> Post Berita</a>
          </li>
          <li class="<?php echo ($active_menu == 'kategori') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/kategori'); ?>"><i class="fa fa-wrench"></i> Kategori</a>
          </li>
        </ul>
      </li>

      <li class="<?php echo ($active_menu == 'pengguna') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/pengguna'); ?>">
          <i class="fa fa-user"></i> <span>Pengguna</span>
        </a>
      </li>

      <li class="<?php echo ($active_menu == 'program') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/program'); ?>">
          <i class="fa fa-calendar"></i> <span>Program</span>
        </a>
      </li>

      <li class="<?php echo ($active_menu == 'pengumuman') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/pengumuman'); ?>">
          <i class="fa fa-volume-up"></i> <span>Pengumuman</span>
        </a>
      </li>

      <li class="<?php echo ($active_menu == 'files') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/files'); ?>">
          <i class="fa fa-heart"></i> <span>Donasi</span>
        </a>
      </li>

      <li class="treeview <?php echo in_array($active_menu, $gallery_menus) ? 'active' : ''; ?>">
        <a href="#">
          <i class="fa fa-camera"></i>
          <span>Gallery Panti</span>
          <span class="pull-right-container">
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">
          <li class="<?php echo ($active_menu == 'album') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/album'); ?>"><i class="fa fa-clone"></i> Album</a>
          </li>
          <li class="<?php echo ($active_menu == 'galeri') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/galeri'); ?>"><i class="fa fa-picture-o"></i> Photos</a>
          </li>
        </ul>
      </li>

      <li class="<?php echo ($active_menu == 'inbox') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/inbox'); ?>">
          <i class="fa fa-envelope"></i> <span>Inbox</span>
          <span class="pull-right-container">
            <small class="label pull-right bg-green"><?php echo $jum_pesan; ?></small>
          </span>
        </a>
      </li>

      <li class="<?php echo ($active_menu == 'komentar') ? 'active' : ''; ?>">
        <a href="<?php echo site_url('admin/komentar'); ?>">
          <i class="fa fa-comments"></i> <span>Komentar</span>
          <span class="pull-right-container">
            <small class="label pull-right bg-green"><?php echo $jum_comment; ?></small>
          </span>
        </a>
      </li>

      <li>
        <a href="<?php echo site_url('admin/login/logout'); ?>">
          <i class="fa fa-sign-out"></i> <span>Keluar</span>
        </a>
      </li>
    </ul>
  </section>
  <!-- /.sidebar -->
</aside>
