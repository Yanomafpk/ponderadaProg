<?php include "../inc/dbinfo.inc"; ?>
<html>
<body>
<h1>Sample page</h1>
<?php

  /* Conexão */
  $connection = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD);

  if (mysqli_connect_errno()) echo "Failed to connect to MySQL: " . mysqli_connect_error();

  $database = mysqli_select_db($connection, DB_DATABASE);

  /* Garantir tabelas */
  VerifyEmployeesTable($connection, DB_DATABASE);
  VerifyAlunosTable($connection, DB_DATABASE);

  /* --- EMPLOYEES --- */
  $employee_name = htmlentities($_POST['NAME'] ?? '');
  $employee_address = htmlentities($_POST['ADDRESS'] ?? '');

  if (strlen($employee_name) || strlen($employee_address)) {
    AddEmployee($connection, $employee_name, $employee_address);
  }

  /* --- ALUNOS --- */
  $aluno_nome = htmlentities($_POST['ALUNO_NOME'] ?? '');
  $aluno_idade = htmlentities($_POST['ALUNO_IDADE'] ?? '');
  $aluno_data = htmlentities($_POST['ALUNO_DATA'] ?? '');

  if (strlen($aluno_nome) && is_numeric($aluno_idade) && strlen($aluno_data)) {
    AddAluno($connection, $aluno_nome, $aluno_idade, $aluno_data);
  }
?>

<!-- Formulário EMPLOYEES -->
<h2>Cadastro de Employees</h2>
<form action="<?PHP echo $_SERVER['SCRIPT_NAME'] ?>" method="POST">
  <table border="0">
    <tr>
      <td>NAME</td>
      <td>ADDRESS</td>
    </tr>
    <tr>
      <td><input type="text" name="NAME" maxlength="45" size="30" /></td>
      <td><input type="text" name="ADDRESS" maxlength="90" size="60" /></td>
      <td><input type="submit" value="Add Employee" /></td>
    </tr>
  </table>
</form>

<!-- Mostrar Employees -->
<table border="1" cellpadding="2" cellspacing="2">
  <tr>
    <td>ID</td>
    <td>NAME</td>
    <td>ADDRESS</td>
  </tr>
<?php
$result = mysqli_query($connection, "SELECT * FROM EMPLOYEES");

while($query_data = mysqli_fetch_row($result)) {
  echo "<tr>";
  echo "<td>",$query_data[0], "</td>",
       "<td>",$query_data[1], "</td>",
       "<td>",$query_data[2], "</td>";
  echo "</tr>";
}
echo "</table>";
mysqli_free_result($result);
?>

<hr>

<!-- Formulário ALUNOS -->
<h2>Cadastro de Alunos</h2>
<form action="<?PHP echo $_SERVER['SCRIPT_NAME'] ?>" method="POST">
  <table border="0">
    <tr>
      <td>Nome</td>
      <td>Idade</td>
      <td>Data de Cadastro</td>
    </tr>
    <tr>
      <td><input type="text" name="ALUNO_NOME" maxlength="100" size="30" /></td>
      <td><input type="number" name="ALUNO_IDADE" /></td>
      <td><input type="date" name="ALUNO_DATA" /></td>
      <td><input type="submit" value="Add Aluno" /></td>
    </tr>
  </table>
</form>

<!-- Mostrar Alunos -->
<table border="1" cellpadding="2" cellspacing="2">
  <tr>
    <td>ID</td>
    <td>Nome</td>
    <td>Idade</td>
    <td>Data de Cadastro</td>
  </tr>
<?php
$result = mysqli_query($connection, "SELECT * FROM ALUNOS");

while($query_data = mysqli_fetch_row($result)) {
  echo "<tr>";
  echo "<td>",$query_data[0], "</td>",
       "<td>",$query_data[1], "</td>",
       "<td>",$query_data[2], "</td>",
       "<td>",$query_data[3], "</td>";
  echo "</tr>";
}
echo "</table>";

mysqli_free_result($result);
mysqli_close($connection);
?>

</body>
</html>


<?php
/* Funções EMPLOYEES */
function AddEmployee($connection, $name, $address) {
   $n = mysqli_real_escape_string($connection, $name);
   $a = mysqli_real_escape_string($connection, $address);

   $query = "INSERT INTO EMPLOYEES (NAME, ADDRESS) VALUES ('$n', '$a');";

   if(!mysqli_query($connection, $query)) echo("<p>Error adding employee data.</p>");
}

function VerifyEmployeesTable($connection, $dbName) {
  if(!TableExists("EMPLOYEES", $connection, $dbName)) {
     $query = "CREATE TABLE EMPLOYEES (
         ID int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
         NAME VARCHAR(45),
         ADDRESS VARCHAR(90)
       )";

     if(!mysqli_query($connection, $query)) echo("<p>Error creating EMPLOYEES table.</p>");
  }
}

/* Funções ALUNOS */
function AddAluno($connection, $nome, $idade, $data) {
   $n = mysqli_real_escape_string($connection, $nome);
   $i = intval($idade);
   $d = mysqli_real_escape_string($connection, $data);

   $query = "INSERT INTO ALUNOS (NOME, IDADE, DATA_CADASTRO) VALUES ('$n', $i, '$d');";

   if(!mysqli_query($connection, $query)) echo("<p>Error adding aluno data.</p>");
}

function VerifyAlunosTable($connection, $dbName) {
  if(!TableExists("ALUNOS", $connection, $dbName)) {
     $query = "CREATE TABLE ALUNOS (
         ID int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
         NOME VARCHAR(100),
         IDADE INT,
         DATA_CADASTRO DATE
       )";

     if(!mysqli_query($connection, $query)) echo("<p>Error creating ALUNOS table.</p>");
  }
}

/* Função genérica para verificar existência de tabela */
function TableExists($tableName, $connection, $dbName) {
  $t = mysqli_real_escape_string($connection, $tableName);
  $d = mysqli_real_escape_string($connection, $dbName);

  $checktable = mysqli_query($connection,
      "SELECT TABLE_NAME FROM information_schema.TABLES 
       WHERE TABLE_NAME = '$t' AND TABLE_SCHEMA = '$d'");

  if(mysqli_num_rows($checktable) > 0) return true;

  return false;
}
?>
