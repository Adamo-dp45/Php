<?php

move_uploaded_file($_FILES['file']['tmp_name'], "encrypted/{$_FILES['file']['name']}");