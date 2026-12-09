<?php
class Dao{
private $pdo;
public function __construct(){
try{
$dsn = "mysql:host=192.168.8.7;dbname=projeto2b8";
$username = "projeto2b8";
$password = "projeto2b8";
$this->pdo=new PDO($dsn,$username,$password);

echo "Conexão efetuada";
}
catch(PDOException $erro){
    echo $erro->getMessage();
}
catch(Exception $erro){
    echo $erro->get_Message();
    echo"<br>erro ao acessar <br> entre em contato com o administarador<br>";
    exit;
}
}
public function autenticar($email, $senha){
    $sql="select * from usuario where email='".$email."' and senha='".$senha."'";
    $stmt = $this->pdo->query($sql);
    $linha = $stmt->fetch();
    return $linha;
}
public function cadastrarUsuario ($nome, $data_nascimento, $email, $senha){
try{
$stmt = $this->pdo->prepare("insert into usuario (nome, data_nascimento, email, senha) values(:nome, :data_nascimento, :email , :senha)");
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':data_nascimento', $data_nascimento);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':senha', $senha);
return $stmt->execute();
}catch(PDOException $e){
    echo ''. $e->getMessage();  
}
public function listarQuantidades(){
    $sql = "select nome, quantidade from medicamento";
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
}