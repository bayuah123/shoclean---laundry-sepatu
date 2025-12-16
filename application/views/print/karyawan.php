<!DOCTYPE html>
<html><head>
    <title></title>
    <style>
    body {
    	width: 90%;
    	margin: auto;
    }

    table {
		border: 1px solid #ddd;
		width: 100%;
		margin-top: 20px;
		margin-bottom: 12px;
		border-collapse: collapse;
		text-align: left;
	}

	td, th {
		border: 1px solid #ddd;
		padding: 12px;
	}

	table th {
		font-weight: bold;
		text-align: left;
	}

	span {
		margin-left: 20px;
	}

	.center {
		text-align: center;
	}

	#no {
		width: 30px;
	}

	</style>
</head><body>
	<h5>Shoclean</h5>	
	<h1>Employee Data Report</h1>
	<?php 
		echo '<p>Active employees on time range</p>';
		echo '<p>From: '.$dari.'<span>To: '.$sampai.'</span></p>';
	?>
    <table>
	<tr>
			<th class="center" id="no">No</th>
			<th>No.</th>
            <th>Nama Karyawan</th>
        	<th>Alamat</th>
            <th>Alamat</th>
            <th>Gaji</th>
            <th>Join</th>
            <th>End</th>
		</tr>
		<?php
            $no = 1;
            foreach ($data_karyawan as $karyawan) {
        ?>
        <tr>
            <th class="center"><?php echo $no++ ?></th>
            <td><?php echo $karyawan->nama_karyawan ?></td>
            <td><?php echo $karyawan->jeniskelamin ?></td>
            <td><?php echo $karyawan->alamat ?></td>
            <td><?php echo $karyawan->no_hp ?></td>
            <td>$<?php echo $karyawan->gaji_perbulan ?></td>
            <td><?php echo $karyawan->tgl_bergabung ?></td>
            <td><?php if ($karyawan->tgl_berhenti == '0000-00-00') { echo '-'; } else { echo $karyawan->tgl_berhenti; } ?></td>
		</tr>
		<?php 
			}
		?>
	</table>
	<p>Note: Year-month-day time format (yyyy-mm-dd)</p>
	<script type="text/javascript">
		window.print();
	</script>
</body></html>