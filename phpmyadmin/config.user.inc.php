<?php
$cfg['blowfish_secret'] = 'y0uSh0uldCh4ng3Th1sS3cr3tK3y!!';

$i = 0;

$i++;
$cfg['Servers'][$i]['auth_type']       = 'cookie';
$cfg['Servers'][$i]['host']            = 'db-master';
$cfg['Servers'][$i]['port']            = '3306';
$cfg['Servers'][$i]['connect_type']    = 'tcp';
$cfg['Servers'][$i]['compress']        = false;
$cfg['Servers'][$i]['AllowNoPassword'] = false;

$cfg['UploadDir'] = '';
$cfg['SaveDir']   = '';
$cfg['TempDir']   = '/tmp';
