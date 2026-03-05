<?php
include "DBConnection.php";
if(isset($_SESSION['username'])){

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Egghub Admin</title>
    <meta name="description" content="Egghub Admin">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="/assets/images/logo/iconlogo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.0/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/design.css">
    
</head>
<style>
textarea{
  border-radius: 10px;
  border:1.5px solid #707072;
}
table { 
	width: 100%; 
	border-collapse: collapse; 
	margin:50px auto;
	}

/* Zebra striping */
tr:nth-of-type(odd) { 
	background: #eee; 
	}

th { 
	background: #e78524; 
	color: white; 
	font-weight: bold; 
	}

td, th { 
	padding: 10px; 
	border: 1px solid #ccc; 
	text-align: left; 
	font-size: 18px;
	}

/* 
Max width before this PARTICULAR table gets nasty
This query will take effect for any screen smaller than 760px
and also iPads specifically.
*/
@media 
only screen and (max-width: 760px),
(min-device-width: 768px) and (max-device-width: 1024px)  {

	table { 
	  	width: 100%; 
	}

	/* Force table to not be like tables anymore */
	table, thead, tbody, th, td, tr { 
		display: block; 
	}
	
	/* Hide table headers (but not display: none;, for accessibility) */
	thead tr { 
		position: absolute;
		top: -9999px;
		left: -9999px;
	}
	
	tr { border: 1px solid #ccc; }
	
	td { 
		/* Behave  like a "row" */
		border: none;
		border-bottom: 1px solid #eee; 
		position: relative;
		padding-left: 50%; 
	}

	td:before { 
		/* Now like a table header */
		position: absolute;
		/* Top/left values mimic padding */
		top: 6px;
		left: 6px;
		width: 45%; 
		padding-right: 10px; 
		white-space: nowrap;
		/* Label the data */
		content: attr(data-column);

		color: #000;
		font-weight: bold;
	}

}
</style>
<body>

    <?php
        include "aside.php";
    ?>
    <div id="right-panel" class="right-panel">
        <?php
            include "header.php";
        ?>
        <div class="content">
            <div class="animated fadeIn">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">All Pages</strong>
                    </div>
                    <div class="card-body">
                        <table>
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Page Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <tr>
                                    <td data-column="S.No">1</td>
                                    <td data-column="Page Name">Egg Powder->Ethiopia</td>
                                    <td data-column="Action"><a href="dynamic_page1.php?page=egg_powder&country=Ethiopia">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">2</td>
                                    <td data-column="Page Name">Egg Powder->India</td>
                                    <td data-column="Action"><a href="dynamic_page1.php?page=egg_powder&country=India">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">3</td>
                                    <td data-column="Page Name">EggHub->Malawi</td>
                                    <td data-column="Action"><a href="dynamic_page1.php?page=egghub&country=Malawi">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">4</td>
                                    <td data-column="Page Name">Demand->India</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=demand&country=india">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">5</td>
                                    <td data-column="Page Name">Demand->Brazil</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=demand&country=brazil">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">6</td>
                                    <td data-column="Page Name">Demand->Colombia</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=demand&country=colombia">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">7</td>
                                    <td data-column="Page Name">Supply->China</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=china">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">8</td>
                                    <td data-column="Page Name">Supply->Kenya</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=kenya">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">9</td>
                                    <td data-column="Page Name">Supply->Turkey</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=turkey">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">10</td>
                                    <td data-column="Page Name">Supply->India</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=india">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">11</td>
                                    <td data-column="Page Name">Supply->Mexico</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=mexico">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">12</td>
                                    <td data-column="Page Name">Supply->Iran</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=iran">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">13</td>
                                    <td data-column="Page Name">Supply->Indonesia</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=indonesia">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">14</td>
                                    <td data-column="Page Name">Supply->Brazil</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=brazil">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">15</td>
                                    <td data-column="Page Name">Supply->Ethiopia</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=ethiopia">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">16</td>
                                    <td data-column="Page Name">Supply->Thailand</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=thailand">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">17</td>
                                    <td data-column="Page Name">Supply->Nepal</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=nepal">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">18</td>
                                    <td data-column="Page Name">Supply->Malawi</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=malawi">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">18</td>
                                    <td data-column="Page Name">Supply->Mozambique</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=mozambique">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">19</td>
                                    <td data-column="Page Name">Supply->South Africa</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=south africa">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">20</td>
                                    <td data-column="Page Name">Supply->Nigeria</td>
                                    <td data-column="Action"><a href="dynamic_page2.php?page=supply&country=nigeria">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">21</td>
                                    <td data-column="Page Name">EggHub->Indonesia</td>
                                    <td data-column="Action"><a href="dynamic_page1.php?page=egghub&country=Indonesia">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">22</td>
                                    <td data-column="Page Name">EggHub->India</td>
                                    <td data-column="Action"><a href="dynamic_page1.php?page=egghub&country=India">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">23</td>
                                    <td data-column="Page Name">EggHub->Ethiopia</td>
                                    <td data-column="Action"><a href="dynamic_page1.php?page=egghub&country=Ethiopia">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">24</td>
                                    <td data-column="Page Name">EggHub->Kenya</td>
                                    <td data-column="Action"><a href="dynamic_page1.php?page=egghub&country=Kenya">Edit</a></td>
                                </tr>
                                <tr>
                                    <td data-column="S.No">25</td>
                                    <td data-column="Page Name">EggHub->Rwanda</td>
                                    <td data-column="Action"><a href="dynamic_page1.php?page=egghub&country=Rwanda">Edit</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
        <?php
            include "footer.php";
        ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    
</body>
</html>
<?php
}
else{
    header("location:index.php");
}
?>