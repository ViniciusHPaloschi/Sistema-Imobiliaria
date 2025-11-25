# Seeders do Projeto Imobiliária

Este diretório contém os seeders para popular o banco de dados com dados de exemplo.

## Seeders Disponíveis

1. **UsuariosSeeder** - Cria usuários admin e corretores
2. **TiposImoveisSeeder** - Cria tipos de imóveis comuns
3. **BairrosSeeder** - Cria bairros de várias cidades brasileiras
4. **ImoveisSeeder** - Cria imóveis de exemplo
5. **DatabaseSeeder** - Executa todos os seeders na ordem correta

## Como Executar

### Executar todos os seeders:
```bash
php spark db:seed DatabaseSeeder
```

### Executar seeders individuais:
```bash
php spark db:seed UsuariosSeeder
php spark db:seed TiposImoveisSeeder
php spark db:seed BairrosSeeder
php spark db:seed ImoveisSeeder
```

## Credenciais de Acesso (após executar UsuariosSeeder)

### Administrador
- **Email:** admin@imobiliaria.com
- **Senha:** admin123

### Corretores
- **Email:** joao@imobiliaria.com / **Senha:** corretor123
- **Email:** maria@imobiliaria.com / **Senha:** corretor123
- **Email:** carlos@imobiliaria.com / **Senha:** corretor123
- **Email:** ana@imobiliaria.com / **Senha:** corretor123

## Dados Criados

### Usuários
- 1 administrador
- 4 corretores

### Tipos de Imóveis
- Casa
- Apartamento
- Cobertura
- Casa de Condomínio
- Terreno
- Sala Comercial
- Loja
- Galpão
- Chácara
- Sítio

### Bairros
- São Paulo: Centro, Jardins, Moema, Vila Madalena, Pinheiros, Itaim Bibi, Brooklin, Alphaville
- Rio de Janeiro: Copacabana, Ipanema, Leblon, Barra da Tijuca
- Belo Horizonte: Savassi, Funcionários, Lourdes
- Curitiba: Centro, Batel, Água Verde

### Imóveis
- 6 imóveis de exemplo distribuídos entre os corretores
- Dados variados (venda/aluguel, diferentes tipos, diferentes cidades)

## Observações

- Os seeders verificam se os dados já existem antes de inserir, então podem ser executados múltiplas vezes sem criar duplicatas
- A senha dos usuários é automaticamente hashada pelo UsuarioModel
- O ImoveisSeeder depende dos outros seeders, então execute-os na ordem ou use o DatabaseSeeder

