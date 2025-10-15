<?php
        $data=json_decode(file_get_contents("conf.json"),true);
        $conn = new mysqli($data['host'], $data['username'], $data['password'], $data['dbname'],$data['port']);  

        if ($conn->connect_errno) {    
        echo "Impossibile connettersi al server:  " . $conn->connect_error . "\n";   
            exit;  
        }  
            // comando SQL  
        $query="SELECT nome,cognome,immagine_profilo,cv from anagrafica";
        $result=$conn->query($query);
        /*
        while ($row = $result->fetch_assoc()) {
            echo $row['nome'] . " , " . $row['cognome'] . " , <img src='{$data['immagini']}{$row['immagine_profilo']}'> , <a href='{$data['cv']}{$row['cv']}'>cv</a>";      
            echo "<br>";    
        }  
        */
        
        $risp=[];//array di righe
        $i=0;//indice
        while ($row = $result->fetch_assoc()) {
            $risp[$i]['nome']=$row['nome'];
            $risp[$i]['cognome']=$row['cognome'];
            $risp[$i]['immagine_profilo']=$row['immagine_profilo'];
            $risp[$i]['cv']=$row['cv'];
            $i++;
        } 
            //echo "var_dump<br>";
        //var_dump($risp);
        //echo "<br>valore in json <br>";
        header("Content-type: application/json");
        $risp2['dati']=$risp;
        echo json_encode($risp2);      
        $conn->close(); 
        ?> 


