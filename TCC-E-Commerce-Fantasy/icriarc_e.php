<tr> 
			<td><strong>Estado:</strong></td>
			
			<td>
		  	  <select name="estado" class="input" >
              <option value="<?=$_SESSION["cli_est"]?>" selected > <?=$_SESSION["cli_est"]?></option>
              <?
		  $resultado = mysql_query("SELECT * FROM estados order by nome");
		  while($linha = mysql_fetch_array($resultado)){
		  echo "<option value=\"$linha[sigla]\">$linha[nome] ($linha[id])</option>";
		  }
		  ?>
            </select>
            </td>					
		</tr>
		
		<tr> 
			<td><strong>Cidade:<br></strong></td>
			<td>
		  	  <select name="cidade" id="cidade" class="input" >
              <option value="<?= $_SESSION["cli_cid"] ?>"><?= $_SESSION["cli_cid"] ?></option>
              <?
		  $resultado = mysql_query("SELECT * FROM cidades order by nome");
		  while($linha1 = mysql_fetch_array($resultado)){
		  echo "<option value=\"$linha1[nome]\">$linha1[nome] ($linha1[id_uf])</option>";
		  }
		  ?>
            </select>
            </td>
		</tr>