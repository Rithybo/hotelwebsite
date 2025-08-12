
    let general_data, contacts_data;
    let contacts_s_form = document.getElementById("contacts_s_form");
    let team_s_form = document.getElementById("team_s_form");
    let member_name_inp = document.getElementById("member_name_inp");
    let member_picture_inp = document.getElementById("member_picture_inp");
    //select data from database
    function get_general() {
        let site_title = document.getElementById("site_title");
        let site_about = document.getElementById("site_about");
        let site_title_inp = document.getElementById("site_title_inp");
        let site_about_inp = document.getElementById("site_about_inp");
        var shutdonw_toggle = document.getElementById("shutdonw-toggle");
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/setting_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        // Define a callback function
        xhttp.onload = function() {
            general_data = JSON.parse(this.responseText);
            site_title.innerHTML = general_data.site_title;
            site_about.innerHTML = general_data.site_about;
            site_title_inp.value = general_data.site_title;
            site_about_inp.value = general_data.site_about;
            if (general_data.shutdown == 0) {
                shutdonw_toggle.checked = false;
                shutdonw_toggle.value = 0;
            } else {
                shutdonw_toggle.checked = true;
                shutdonw_toggle.value = 1;
            }
        }
        // Send a request
        xhttp.send("get_general");
    }

    function submitGeneral() {
        const siteTitle = document.getElementById('site_title_inp').value;
        const siteAbout = document.getElementById('site_about_inp').value;
        // Simple validation
        if (!siteTitle || !siteAbout) {
            alert('Please fill in all fields.');
            return;
        }
        upd_general(siteTitle, siteAbout);
    }


    //update data from database
    function upd_general(site_title_val, site_about_val) {
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/setting_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhttp.onload = function() {
            var myModalEl = document.getElementById('editModal');
            var modal = bootstrap.Modal.getInstance(myModalEl);
            if (modal) {
                modal.hide();
            }
            console.log('Response status:', this.status);``
            console.log('Response text:', this.responseText);

            if (this.responseText == 1) {
                alert('success', 'Changes saved!');
                get_general(); // Refresh data
            } else {
                alert('error', 'No saved');
            }
            // }
        };
        // console.log('Sending:', 'site_title=' + encodeURIComponent(site_title_val) + '&site_about=' + encodeURIComponent(site_about_val) + '&upd_general');
        xhttp.send('site_title=' + encodeURIComponent(site_title_val) + '&site_about=' + encodeURIComponent(site_about_val) + '&upd_general');
    }

    function get_contacts() {
        let contact_p_id = ['address', 'gmap', 'pn1', 'pn2', 'email', 'fb', 'inst', 'tw'];
        let ifram = document.getElementById("iframe");
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/setting_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        // Define a callback function
        xhttp.onload = function() {
            contacts_data = JSON.parse(this.responseText);
            contacts_data = Object.values(contacts_data);
            // console.log(contacts_data);
            for (i = 0; i < contact_p_id.length; i++) {
                document.getElementById(contact_p_id[i]).innerText = contacts_data[i + 1];
            }
            contacts_inp(contacts_data);
            iframe.src = contacts_data[9];
        }
        // Send a request
        xhttp.send("get_contacts");
    }

    function contacts_inp(data) {
        let contact_value = ['address_inp', 'gmap_inp', 'pn1_inp', 'pn2_inp', 'email_inp', 'fb_inp', 'inst_inp', 'tw_inp', 'iframe_inp'];
        for (i = 0; i < contact_value.length; i++) {
            document.getElementById(contact_value[i]).value = data[i + 1];
        }
    }
    contacts_s_form.addEventListener('submit', function(e) {
        e.preventDefault();
        upd_contacts();
    });

    function upd_contacts() {
        let index = ['address', 'gmap', 'pn1', 'pn2', 'email', 'fb', 'inst', 'tw', 'iframe'];
        let contact_p_id = ['address_inp', 'gmap_inp', 'pn1_inp', 'pn2_inp', 'email_inp', 'fb_inp', 'inst_inp', 'tw_inp', 'iframe_inp'];
        console.log(contact_p_id);
        let data_str = "";
        for (i = 0; i < index.length; i++) {
            data_str += index[i] + "=" + document.getElementById(contact_p_id[i]).value + '&';
        }
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/setting_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        var myModalEl = document.getElementById('contactsModal');
        var modal = bootstrap.Modal.getInstance(myModalEl);
        if (modal) {
            modal.hide();
        }
        xhttp.onload = function() {
            if (this.responseText == 1) {
                alert('success', 'Changes saved!');
                get_contacts();
            } else {
                alert('error', 'No changes made!');
            }
        }
        //  console.log(data_str);
        //  console.log('Sending:', data_str += "upd_contacts");
        xhttp.send(data_str += "upd_contacts");
    }

    function upd_shutdown(val) {
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/setting_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhttp.onload = function() {
            console.log('Response status:', this.status);
            console.log('Response text:', this.responseText);

            if (general_data.shutdown == 0) {
                alert('success', 'Site has been shutdown!');
            } else {
                alert('success', 'Shuotdwon mode off!');
            }
            get_general(); // Refresh data
        };
        // console.log('Sending:', 'site_title=' + encodeURIComponent(site_title_val) + '&site_about=' + encodeURIComponent(site_about_val) + '&upd_general');
        console.log('Sending:', 'upd_shutdown=' + val);

        xhttp.send('upd_shutdown=' + val);
    }
    team_s_form.addEventListener('submit', function(e) {
        e.preventDefault();
        add_member();
    });



    function add_member() {
        let data = new FormData();
        data.append('name', member_name_inp.value);
        data.append('picture', member_picture_inp.files[0]);
        data.append('add_member', ''); // Appending the form action identifier
        fetch('ajax/setting_crud.php', {
                method: 'POST',
                body: data
            })
            .then(response => response.text())
            .then(responseText => {
                var myModalEl = document.getElementById('editManagerment');
                var modal = bootstrap.Modal.getInstance(myModalEl);
                modal.hide();
                console.log(responseText);
                let trimmedResponse = responseText.trim();
                if (trimmedResponse == 'inv_img') {
                    alert('error', 'Only JPG and PNG images are allowed');
                } else if (trimmedResponse == 'inv_size') {
                    alert('error', 'Images should be less than 2MB!');
                } else if (trimmedResponse == 'Upload_failed') {
                    alert('error', 'Images upload failed. Server Down!');
                } else {
                    alert("success", 'New member added!');
                    member_name_inp.value = '';
                    member_picture_inp.value = '';
                    get_members();
                }
            })
            .catch(error => {
                console.error('error:', error);
            });
    }


    function get_members() {
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/setting_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        // Define a callback function
        xhttp.onload = function() {
            document.getElementById('team-data').innerHTML = this.responseText;

        }
        // Send a request
        xhttp.send("get_members");
    }

    function rem_member(val) {
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/setting_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhttp.onload = function() {
            console.log("Server Response: ", xhttp.responseText); // Log the full response for debugging
            if (this.responseText == 1) {
                alert('success', 'Member removed!');
                get_members(); // Assuming get_members() fetches updated member list
            } else {
                alert('error', 'Server down!'); // Show detailed error from server
            }
        }
        xhttp.send('rem_member=' + val); // Send the ID of the member to be removed
    }
    window.onload = function() {
        get_general();
        get_contacts();
        get_members();
    }
