
	<?php
		//require_once(__DIR__ . '/app/controller/db.php');

		// Create connection
		$conn = Connect();

		$sql = "SELECT * FROM webcast_info LIMIT 1";
		$result = $conn->query($sql);

		if ($result->num_rows > 0) { // if any rows were returned
		$row = mysqli_fetch_assoc($result);

			echo '<!-- resources 1-->
			<div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
				<div class="modal-dialog facebook" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							<h4 class="modal-title">'.$row["ename_en"].'</h4>						
						</div>
						<div class="modal-body">
							<div class="app-grids">
								<div class="app">
							
							<div id="contact">
							<h5>Get resources for '.$row["ename_en"].' tagged: "The Final Solution: Jesus" using the links given below!</h5>
							</div><br>

							<div class="resource-devices">
								<div><h5>Retreat Handbill</h5>
								<a href="http://bit.ly/2ELgXJa" class="buttonDownload" target="_blank">Download</a></div><br>
								
								<div><h5>Adult Program Sheet</h5>
								<a href="http://bit.ly/38Y3N9X" class="buttonDownload" target="_blank">Download</a></div><br>
								
								<div><h5>Campus Program Sheet</h5>
								<a href="http://bit.ly/2PKI8Kz" class="buttonDownload" target="_blank">Download</a></div><br>
								
								<div><h5>Youth Program Sheet</h5>
								<a href="http://bit.ly/2SfZQra" class="buttonDownload" target="_blank">Download</a></div><br>
								
								<div><h5>Children Program Sheet</h5>
								<a href="http://bit.ly/2Sfk8Ru" class="buttonDownload" target="_blank">Download</a></div><br>

								<!--<h5>Visual Aids for Children</h5>
								<a href="#" class="buttonDownload" target="_blank">Download</a>-->

								<div><h5>Download Retreat Messages</h5>
								<a href="http://bit.ly/2ZeHvMp" class="buttonDownload" target="_blank">Download</a></div><br>
								
								<div class="clearfix"> </div>
							</div>
						
						<!--<div class="col-md-7 app-image">
							<img src="assets/images/dmanna.png" alt="">
						</div>-->
						<div class="clearfix"></div>
					</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- //resources 1-->';
		} 
		$conn->close();
	?>