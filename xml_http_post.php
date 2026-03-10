<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
    label{
        width:150px;
        display: inline-block;
        padding: 1%;
    }
    #form_val{
        margin:auto;
    }
</style>
</head>
<body>

    <section>
        <form id="form_val" method="post" enctype="multipart/form-data" action="insert_data.php"  >
            <div>
                <label>Age</label>
                <input type="text" name="age" id="age" required />
           </div>
            <div>
            <!--     <label>Second Name</label>
             -->    <input type="button" name="second_name" id="second_name" value="submit" />
            </div>
        </form>
        <script>
            document.getElementById("second_name").addEventListener("click",function(e){
                e.preventDefault();
                let age=document.getElementById("age").value;
                var xmlht=new XMLHttpRequest();
                xmlht.open("GET","get_data.php?age="+age,true);
                xmlht.send();
                xmlht.onload=function(){
                var data=xmlht.responseText;
                console.log(data);

                }

            })

    