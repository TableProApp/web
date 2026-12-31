---
title: Política de privacidade
description: Dados coletados pelo TablePro, finalidades, destinatários, retenção, escolhas e direitos.
updatedAt: "2027-01-01"
---

Esta política cobre TablePro para Mac, Windows, Linux, iPhone e iPad; tablepro.app; docs.tablepro.app; e serviços de conta, compras, suporte e newsletter. O [inventário técnico](https://docs.tablepro.app/account/privacy) lista campos, destinos e controles. O código está no [repositório público]({github}). A conta TablePro também é a conta do OSMates, então esta política cobre o que o OSMates envia a ela e as compras do OSMates. A [política de privacidade do OSMates](https://osmates.com/privacy) cobre o app e o site dele.

## Resumo {#summary}

Consultas e resultados comuns passam entre seu dispositivo e seu banco de dados. Dados de uso não contêm SQL, linhas ou credenciais. Conteúdo que você escolhe sincronizar com o TablePro Sync ou publicar na Team Library é diferente: é armazenado no nosso servidor, ou no da sua organização, se você usar um. O conteúdo do TablePro Sync vai para lá com criptografia ponta a ponta, e não podemos lê-lo; ainda vemos metadados, como quantos itens de cada tipo você sincroniza, o tamanho aproximado deles e quando mudam. O conteúdo da Team Library continua legível para nós, exceto as senhas, que vão com criptografia ponta a ponta. Os [links compartilhados](#shared-links) também ficam no nosso servidor: podemos lê-los, e qualquer pessoa com o link pode abri-los, com a senha, se você definir uma. Conteúdo enviado ao suporte ou compartilhado com IA e ferramentas externas chega a esses destinatários.

Dados de uso vêm ativados no Mac, Windows e Linux, com opção de desativar. As versões para Windows até a 0.1.1 não enviam nenhum. O app publicado para iPhone e iPad só envia após consentimento. A análise direta pode se ligar à conta e às compras. Desativar não interrompe solicitações da conta ou análises do servidor.

O site mede visitas e carrega Crisp em todas as páginas. Cookies do Google Analytics dependem da sua escolha. Newsletters medem aberturas e cliques. Excluir a conta deixa alguns registros, inclusive no PostHog e Crisp. Leia [retenção](#retention) e [direitos](#rights). O [controlador](#controller) atende solicitações mesmo sem conta.

Uma conta TablePro serve TablePro e OSMates. Os dados de conta dos dois produtos ficam em um banco de dados, eventos do servidor indicam seu produto, e exportação e exclusão cobrem ambos. Veja [uma conta para os dois produtos](#osmates).

<span id="contact"></span>

## Responsável {#controller}

{publisherName}, desenvolvedor individual no {publisherCountry}, é o controlador dos dados pessoais descritos. Contato: [{email}](mailto:{email}). Não temos encarregado de proteção de dados. Para equipes, controlamos registros de conta, convites e serviço. Processamos conteúdo da Team Library conforme instruções da equipe, que decide o que publicar e quem acessa. {publisherName} também desenvolve o OSMates e é o controlador dos dados do OSMates na conta TablePro. Para relatórios dos Macs de uma equipe do OSMates, a equipe é a controladora e nós somos seu operador, como descreve [Relatórios de Macs para uma equipe do OSMates](#osmates-team-macs).

<span id="lawful-basis"></span>

## Dados e finalidades {#data-use}

Para EEE e Reino Unido, cada finalidade indica a base legal: contrato (artigo 6(1)(b)), interesse legítimo (6(1)(f)), consentimento (6(1)(a)) ou obrigação legal (6(1)(c)). Não tomamos decisões automatizadas com efeitos legais ou de importância semelhante.

<span id="mac-account"></span>

### Contas e dispositivos {#account}

O uso local gratuito dispensa conta. Serviços de conta precisam do seu e-mail. Guardamos nome, idioma, métodos de acesso, licenças, pedidos, dispositivos, funções e assentos de equipe. O registro Mac/Windows/Linux envia ID da máquina, nome, plataforma e versões do app/sistema. O nome do dispositivo pode conter seu nome. Isso é separado dos dados de uso. Finalidade e base são fornecer conta e plano por contrato.

O acesso usa links e códigos por e-mail, passkeys, Apple, GitHub ou Google. Passkeys incluem chave pública, nome, estado de sincronização e datas de uso. Provedores de identidade fornecem ID e e-mail verificado; Apple pode fornecer nome. Seu token é criptografado e revogado ao desvincular Apple ou excluir conta. Mudanças são registradas com IP e user agent. O interesse legítimo é proteger contas e investigar abusos.

O [portal]({account}) permite editar perfil e acesso, gerenciar dispositivos, exportar JSON e excluir a conta. Não é possível excluir enquanto você possui equipe com outros membros. Exportação e exclusão cobrem TablePro e OSMates: a exportação marca cada licença, dispositivo e assento com seu produto, e antes da exclusão o portal indica cada produto da conta. A exclusão cancela toda assinatura ativa dos dois produtos, sem reembolso. [Retenção](#retention) explica o que fica.

### Uma conta para TablePro e OSMates {#osmates}

A conta TablePro é uma única conta para TablePro e OSMates, no mesmo servidor. Os dados de conta dos dois produtos ficam em um banco de dados. Perfil, métodos de acesso e participação em equipes valem para ambos; licenças, pedidos, dispositivos e assentos pertencem cada um a um produto, e um assento em um produto não é assento no outro. Team Library, Pro para estudantes e professores e a newsletter são só do TablePro.

Entrar no OSMates registra o Mac como descrito em [contas](#account), com um identificador derivado do UUID de hardware dele, nunca o próprio UUID. Depois o Mac recebe as licenças do OSMates como um direito assinado. Um Mac sem internet é ativado com um arquivo de ativação feito para seu identificador, que traz o ID da sua conta e as licenças dele; guardamos um registro de cada arquivo. O AWS KMS assina os direitos e arquivos de ativação do OSMates e por isso recebe o conteúdo deles.

As contas do serviço de contas anterior do OSMates, em account.osmates.com, passam para a conta TablePro segundo estas regras. Uma conta cujo e-mail coincide com o de uma conta TablePro é unida a ela se os dois endereços estiverem verificados. Uma conta sem correspondência passa como conta própria. Se só coincidir um endereço não verificado ou um acesso vinculado, unimos manualmente a conta a essa conta ou a deixamos para trás; uma conta deixada para trás é excluída com o banco de dados anterior. Guardamos o ID de conta anterior ligado à conta para encontrá-la no suporte, inclusive a partir de arquivos de ativação emitidos antes da mudança. Passkeys criadas para osmates.com não passam; crie novas no portal. Mover e unir contas se baseia no nosso interesse legítimo em manter uma só conta por pessoa, com suas licenças e dispositivos; você pode se opor pelos seus [direitos](#rights).

### Relatórios de Macs para uma equipe do OSMates {#osmates-team-macs}

Proprietários e administradores de uma equipe do OSMates podem ativar relatórios diários dos Macs da equipe. Um Mac só envia relatórios se executa o app oficial do OSMates conectado a uma conta com assento nessa equipe, o perfil de configuração da organização nomeia a equipe nesse Mac e um proprietário ou administrador aprovou esse Mac na página Macs da equipe no portal. Até lá, o Mac apenas pede, e a equipe vê o nome do dispositivo e o nome ou e-mail do membro.

Um relatório contém a versão, o canal e a edição do app; o modelo, a versão do macOS, a memória e o espaço livre do Mac, e se sua chave de login está no Secure Enclave; cada configuração gerenciada em vigor, por nome com um hash SHA-256 do valor; o dia e o resultado da última exportação diária de auditoria; o número de máquinas temporárias; e, para até 256 outras máquinas, um ID opaco, o sistema e a versão, a origem, as configurações de rede, compartilhamento de pastas, área de transferência e sandbox, e processadores, memória e tamanho do disco. Não contém nomes de máquinas, nome do dispositivo, caminhos de arquivos, conteúdo de dentro de uma máquina nem uso. [A lista do OSMates](https://osmates.com/privacy/macs) nomeia cada campo.

Nesses relatórios, a equipe decide o que é coletado e para quê, então ela é a controladora e nós somos seu operador. Nós os guardamos em nosso servidor da OVH, mostramos aos proprietários e administradores da equipe conforme as instruções dela e não os usamos para mais nada. Eles nunca chegam ao PostHog ou ao Crisp, nunca são enviados por e-mail e ficam fora da exportação da conta, por serem registros da equipe. Os eventos de auditoria da equipe registram quando um Mac pediu, foi aprovado ou saiu, sem nenhum relatório. [Retenção](#retention) diz quando os relatórios são excluídos.

### Compras {#purchases}

{merchant} (Polar Software, Inc.) é merchant of record e revendedor. Coleta nome, e-mail, endereço de cobrança e dados de pagamento sob seus termos. Cuida de pagamento, impostos, recibos e disputas. Nunca recebemos os dados completos do cartão. {merchant} vende TablePro e OSMates. Mantém um registro de cliente por conta, e um por equipe, para os dois produtos, e seu portal do cliente mostra os pedidos de ambos.

Enviamos compra, idioma, origem da visita e IP para checkout, impostos e moeda. Recebemos dados do comprador/cobrança, valores, IDs de pedido/assinatura, renovações, cancelamentos e reembolsos. Pedidos mantêm e-mail, país, valores e atribuição. Compra sem login cria conta não verificada para o e-mail se necessário. Motivos e comentários de cancelamento vão a {merchant} e ficam na assinatura. O tratamento cumpre contrato; registros fiscais/contábeis atendem obrigações legais. Sem dados obrigatórios o checkout não termina. Gerencie cobrança no [portal de {merchant}]({portal}); veja [termos](/pt-BR/terms) e [reembolsos](/pt-BR/refund-policy). Compras do OSMates exigem uma conta conectada; valem para elas os [termos](https://osmates.com/terms) e a [política de reembolso](https://osmates.com/refund) do OSMates.

### Pro para estudantes e professores {#education}

Quando você solicita o Pro para estudantes e professores, perguntamos sua faixa etária (menos de 13, 13 a 15, 16 a 17, ou 18 ou mais) e, se tiver menos de 18, se seu pai, sua mãe ou seu responsável legal concorda. Guardamos a faixa e essa resposta, nunca a data de nascimento, e recusamos qualquer pessoa com menos de 13 anos. Comparamos o e-mail da sua conta com uma lista pública de domínios de instituições de ensino, enviamos a ele um código de confirmação e registramos na Licença o domínio da instituição que deu direito a ela. O PostHog recebe esse domínio, nunca seu endereço.

Se seu endereço não puder ser verificado assim, você pode enviar um documento da sua instituição de ensino a partir dos 16 anos. Guardamos sua função (estudante ou professor), seu nome completo, o nome e o site da sua instituição, seu número de matrícula apenas como hash com chave que não pode ser revertido, o documento ou um link para sua página de docente, o país informado pela Cloudflare para a solicitação, e o horário e a versão do texto do seu consentimento. Usamos esses dados para decidir, a seu pedido, se você tem direito antes de lhe dar a Licença; a base são diligências pré-contratuais que você solicita (artigo 6(1)(b)), e você também dá seu consentimento no formulário. Comparamos a impressão digital de um documento e o hash de um número de matrícula com as solicitações de outras contas para evitar abusos.

O arquivo aguarda em um bucket próprio do Cloudflare R2, sem backup, até decidirmos, e é excluído quando decidimos ou após 14 dias se ninguém o analisou. Ele nunca entra em nosso banco de dados, logs, e-mails ou backups. Não envie carteira de identidade, passaporte nem cartão bancário; se algum chegar, nós o recusamos e excluímos imediatamente. [Retenção](#retention) cobre o registro da decisão.

### Equipes e conteúdo compartilhado {#library}

Quem convida fornece e-mail, função e assento. Proprietários e administradores veem nomes/e-mails, convites e mudanças, incluindo endereços convidados, mas não IPs ou navegadores do log. Membros veem equipe, plano, assentos e própria função. Usamos os registros para cumprir o serviço contratado.

No Mac e no Windows, publicar na Team Library envia configurações de conexão e consultas salvas ao servidor para membros autorizados. Inclui host, porta, banco, usuário, SSH/SSL, comandos iniciais, Tunnel Command e IA. Consultas incluem nomes, SQL, palavras-chave e pastas. Podemos ler esses dados. A senha da conexão, a senha SSH e o segredo TOTP vão com criptografia ponta a ponta usando a chave da equipe, que chega a um membro quando um proprietário ou administrador o confirma; nós os guardamos como texto criptografado. Eles só vão enquanto a equipe sincroniza senhas, e desativar isso remove do nosso servidor as senhas guardadas da equipe. Frases secretas de chaves ficam no seu computador. Segredos escritos em SQL ou texto livre não são removidos e continuam legíveis. A biblioteca mostra o último autor. Os membros também veem quando as chaves de outro membro mudaram e quem confirmou quem. Sair da equipe não apaga o conteúdo. Veja [prazos de exclusão](#retention). Team Catalog grava arquivos na pasta compartilhada escolhida.

### Links compartilhados {#shared-links}

Um link compartilhado coloca uma consulta ou um resultado no nosso servidor. Qualquer pessoa com o link, e com a senha, se você definir uma, pode abri-lo sem conta. Guardamos título, nota, tipo de banco de dados, SQL e a data de término que você escolhe, além das linhas e dos nomes das colunas de um resultado. O SQL é guardado mesmo com **Hide SQL** ativado. As colunas são removidas ou mascaradas no seu computador: os valores de uma coluna removida nunca chegam até nós, e os de uma coluna mascarada chegam só como a máscara os deixa. O conteúdo de um link não tem criptografia ponta a ponta, e podemos lê-lo. Guardamos a senha como hash.

Contamos quantas vezes um link é aberto e guardamos a hora da última visualização, sem um registro por visitante. Os logs do servidor ainda registram o endereço IP, o user agent e a página de cada solicitação, como nos nossos [sites](#website). A finalidade e a base são fornecer o link que você cria, por contrato.

**Report this link** nos envia seu motivo, com detalhes e um e-mail de contato, se você os informar. Nós os guardamos para analisar o link, com um hash com chave do seu endereço IP no lugar do endereço. O formulário carrega o Cloudflare Turnstile. Nosso interesse legítimo é prevenir abusos. Veja [prazos de exclusão](#retention).

### TablePro Sync {#sync}

O TablePro Sync fica desativado até você escolhê-lo no app para Mac ou Windows e exige Pro, um assento Team ou um assento no servidor da sua organização. Ele envia o que você sincroniza ao nosso servidor, ou ao servidor da sua organização, se você fez login em um. Essa organização opera o próprio servidor e decide por quanto tempo os dados ficam lá; esta seção cobre o nosso.

Ele sincroniza conexões, grupos e tags, projetos, perfis SSH e de credenciais, consultas salvas e suas pastas, favoritos, pastas de tabelas, configurações e histórico de consultas. Conexões que você marca como Local only ficam no dispositivo. Senhas sincronizam a menos que você desative isso: senhas de conexão, SSH e perfis de credenciais, frases secretas de chaves e segredos TOTP.

Tudo o que o TablePro Sync sincroniza é criptografado ponta a ponta no seu dispositivo, com chaves que seus dispositivos aprovados guardam e sua chave de recuperação restaura: conexões com seus hosts, nomes de usuário e caminhos de arquivos, perfis, consultas salvas com seu SQL, configurações, favoritos, senhas e outros segredos, e histórico de consultas. Nós o guardamos como texto criptografado sob IDs que não nomeiam nada, e não podemos lê-lo. Versões beta anteriores à 0.89.0-beta.6 enviavam esses itens, exceto senhas e histórico, em forma legível; apagamos essas cópias do nosso servidor, e os [backups](#retention) ainda podem guardá-las. Para o serviço funcionar, ainda vemos o seguinte. Quem e quando: sua conta, equipes e papéis; seus dispositivos com nome, plataforma e versão do app; o horário e o endereço IP de cada sincronização; pedidos de aprovação de dispositivos com plataforma e horário, e redefinições de chaves pendentes e seus cancelamentos; uma impressão digital de chave que liga cada solicitação a um dispositivo; e qual conta e qual dispositivo alteraram cada registro por último. Chaves: suas chaves públicas e quando mudam, por exemplo quando você remove um dispositivo, recupera a conta, substitui sua chave de recuperação ou redefine as chaves; quais dispositivos cada versão das suas chaves mantém; e, em uma equipe, quem confirmou quem e quando, e quem substituiu cada chave da equipe. A forma dos seus dados: o tipo de cada item, ou seja, quantos itens de cada tipo você tem e quando cada um mudou; quais itens contêm quais tipos de segredo, como quais conexões têm senha, e a qual item cada segredo pertence; a versão de chave e o tamanho aproximado de cada item, segredo e entrada do histórico; e quantas entradas de histórico você tem, seus tamanhos e quando foram enviadas. Os IDs das entradas do histórico são aleatórios e enviados em lotes, então não revelam quando você executou uma consulta. Uma sessão conectada que ainda não foi aprovada pode ler os mesmos dados de chaves. Logs do servidor registram o endereço IP e o user agent de cada solicitação, e ações-chave, como aprovar um dispositivo ou redefinir chaves, ficam registradas com esses dados nos eventos de auditoria da sua conta.

A finalidade e a base são fornecer o serviço de sincronização que você escolhe, por contrato. Dados sincronizados ficam até você excluí-los, redefinir suas chaves ou excluir sua conta, inclusive após o fim do seu plano; veja [retenção](#retention). A exportação da conta no portal não inclui dados sincronizados; seus dispositivos os guardam.

### Análise de uso e serviço {#analytics}

Nosso interesse legítimo é entender uso, corrigir problemas e medir compras. Mac/Windows/Linux enviam dados de [Seus apps](#apps). O servidor envia eventos de acesso, compras, dispositivos e equipes ao PostHog com IDs de conta, sem nomes/e-mails. IDs ligam uso e serviço. Os eventos do servidor cobrem TablePro e OSMates: cada evento sobre um produto o indica, e uma conta que usa ambos é uma só pessoa no PostHog. O interruptor para eventos do app, não solicitações necessárias ou eventos do servidor. Exerça [direitos](#rights) para oposição ou exclusão.

### Newsletter e e-mail {#newsletter}

Amazon SES envia códigos, convites, avisos e newsletters. E-mails de acesso, conta e licença cobrem TablePro e OSMates; newsletters são só do TablePro. E-mails de serviço cumprem o solicitado. Novas inscrições precisam de confirmação e consentimento. Guardamos endereço, idioma, datas de inscrição/confirmação, IPs, user agents, página e versão do consentimento.

Cada newsletter mede aberturas e cliques de todos os destinatários por imagem e `links.news.tablepro.app`. Amazon SES recebe hora, link, IP e user agent e passa ao servidor para contagem. Bloquear imagens para aberturas, não cliques. Links de cancelamento e e-mail não são rastreados. Não há opção separada para medição. Cancele na newsletter ou pelo controle de um clique do app de e-mail; não enviamos confirmação depois. Nova inscrição precisa confirmar. Falhas permanentes e denúncias de spam param envios. Solicite exclusão em [contato](#controller).

A lista antiga transferiu todo endereço não cancelado, confirmado ou não, incluindo compradores, titulares de licença e inscritos beta. Cancelados continuaram assim; falhas e denúncias entraram na lista de supressão. Veja [retenção](#retention).

### Suporte {#support}

Mensagens, anexos e diagnósticos chegam a nós e ao serviço escolhido. Podem conter dados ou segredos que você incluir. Crisp recebe IP, navegador e páginas vistas quando o chat carrega no site/portal. Guarda IP se você iniciar conversa. Fornecemos idioma e, no portal autenticado, e-mail e ID da conta. No portal, o chat também indica o produto da página, TablePro ou OSMates. Carregar chat em cada página atende ao interesse legítimo de suporte. Conversas iniciadas usam consentimento.

## Seus apps {#apps}

| App e versão | Dados de uso | Controle |
| --- | --- | --- |
| Mac 0.86.0, desde 0.86.0-beta.1 | Direto ao PostHog; ativado | Settings > General > Privacy |
| Windows até 0.1.1 | Nenhum enviado pelo app | Não é necessário |
| Windows depois da 0.1.1 | Direto ao PostHog; ativado por padrão | Settings > General > Privacy |
| Linux desde 0.1.0-beta.1 | Direto ao PostHog; ativado | Preferences > General > Privacy |
| iPhone/iPad publicados | Relatório pelo servidor; desativado até consentir | Settings > Privacy |

<span id="mac-local"></span>

### Dados no dispositivo {#local-data}

Logs locais e abas abertas ficam no dispositivo. Listas de conexões e histórico de consultas também ficam lá, salvo se você ativar o [TablePro Sync](#sync), que os envia com criptografia ponta a ponta, ou escolher um recurso de compartilhamento. Tráfego de banco vai aos seus servidores. Senhas usam o armazenamento de credenciais da plataforma; TablePro Sync e Team Library também as enviam, com criptografia ponta a ponta. Mac referencia chaves SSH onde estão no disco. Análise não inclui hosts, usuários, SQL, linhas ou credenciais. TablePro Sync, Team Library, [links compartilhados](#shared-links), [integrações](#integrations) e suporte têm as exceções descritas.

### Mac {#mac-app}

Análise direta e comportamento de conta começam em 0.86.0, incluindo 0.86.0-beta.1. Login registra o Mac e busca o plano. O token fica no Keychain desse Mac e nunca sincroniza pelo iCloud Keychain. Uma chave de licença existente é trocada por login e excluída localmente.

#### Dados de uso do Mac {#mac-usage-report}

Ativados por padrão, sem pergunta antes do primeiro evento. Desative **Share usage data** em **Settings > General > Privacy**. Iniciar com a opção desligada não inicia PostHog. Nenhum relatório automático de falha é enviado; seu coletor está desativado.

Eventos cobrem uso diário com tipos/quantidade de conexões abertas, primeira tentativa, sucesso e primeira consulta por tipo, bloqueios pagos e motivos, cliques de upgrade, método de login/logout e perguntas de compra de licença com respostas. PostHog adiciona contexto de dispositivo, tela, rede, sessão, app e sistema. Recebe IP e deriva localização aproximada. Antes do login, ID aleatório sem perfil pessoal. Depois, ID de conta com perfil de versões, arquitetura, idioma e localização. Logout cria novo ID. Veja [campos e destinos](https://docs.tablepro.app/account/usage-data).

#### Atualizações e plugins {#mac-updates}

Feed e catálogo vêm do GitHub por updates.tablepro.app. Downloads e contagens também alcançam GitHub. Pedidos levam IP/user agent. Desative **Automatically check for updates** em **Settings > General > Software Update** para parar verificações automáticas. O catálogo não tem interruptor. [Detalhes técnicos](https://docs.tablepro.app/account/usage-data#older-versions) incluem o feed antigo.

#### Versões antigas do Mac {#mac-license}

Antes de 0.86.0, a mesma opção ativada controla relatório ao servidor. Contém ID da máquina com hash, dados app/sistema, tipos/quantidade de conexões, licença e datas de primeira tentativa/sucesso. Configurações de atualização enviadas são descartadas. O servidor atual repassa ao PostHog com país Cloudflare, sem IP/chave e sem perfil. O ID pode ligar dispositivos da conta. Não há histórico dedicado agora, mas jobs, logs, backups e arquivo antigo podem manter dados. Veja [retenção](#retention).

Versões antigas só contatam licença após inserir chave. Enviam chave, ID, nome Mac e versões. Dispositivos pertencem à conta; ativação/desativação são auditadas com IP/user agent. O [inventário](https://docs.tablepro.app/account/usage-data#older-versions) mantém campos e frequência.

### Windows {#windows-app}

O login registra o computador conforme [contas](#account), com um identificador derivado do ID de máquina do Windows, nunca o próprio ID. As senhas e o seu login ficam no Gerenciador de Credenciais do Windows. Depois de uma falha, o app salva um relatório no seu computador e oferece mostrá-lo. Ele nunca envia o relatório.

Quando você usa IA, o app busca uma lista de modelos de IA em updates.tablepro.app. A versão 0.1.0 também pede a esse endereço um arquivo de atualização ao iniciar e uma vez por dia. Essas solicitações levam seu endereço IP.

O app e suas atualizações vêm da Microsoft Store, conforme a [declaração de privacidade da Microsoft](https://privacy.microsoft.com/privacystatement). A Microsoft nos dá, como editores, relatórios sobre instalações, com país, faixa etária e gênero quando os tem, e o código de campanha do link que levou à nossa página na Store; sobre o uso, como dispositivos ativos, sessões e desinstalações; e sobre falhas, com o modelo do dispositivo e a compilação do Windows, e às vezes um rastreamento de pilha ou um arquivo de diagnóstico. As configurações de privacidade do seu dispositivo podem limitar os dados de falhas. Lemos esses relatórios com base em nosso interesse legítimo de entender o uso e corrigir problemas. A Microsoft decide por quanto tempo os mantém.

#### Dados de uso do Windows {#windows-usage-data}

Ativados por padrão nas versões depois da 0.1.1; as versões até a 0.1.1 não enviam nenhum. Na primeira abertura de uma versão que os envia, uma barra avisa isso até você fechá-la. Desative **Share usage data** em **Settings > General > Privacy**. Sua organização também pode desativá-los.

Os eventos vão direto ao PostHog EU. Cobrem uso diário com tipos/quantidade de conexões abertas, primeira tentativa, sucesso e primeira consulta por tipo, bloqueios pagos e motivos, cliques de upgrade, método de login/logout e perguntas de compra de licença com respostas. Levam um ID de instalação ou de conta e as versões do app e do Windows. PostHog recebe IP e deriva localização aproximada. Antes do login, ID aleatório de instalação sem perfil pessoal. Depois, ID de conta com perfil de versões, arquitetura, idioma de exibição e localização, que liga uso e compras. Logout cria novo ID. Uma conta em um servidor de empresa nunca é enviada. Nenhum host, SQL, linha ou credencial. Veja [campos e destinos](https://docs.tablepro.app/account/usage-data).

Desligar para novos envios. Pedido em andamento pode terminar. Não exclui eventos anteriores nem interrompe conta e análise do servidor. Veja [retenção](#retention) e [direitos](#rights).

### iPhone e iPad {#ios-app}

O app publicado não envia relatório antes de **Share Usage Data** no início ou em **Settings > Privacy**. A base é consentimento. Relatório diário passa pelo servidor ao PostHog sem IP, com país Cloudflare e sem perfil. Contém ID Apple com hash, plataforma, versões, arquitetura, idioma, tipos/quantidade de conexões e datas de primeira tentativa, sucesso e primeira consulta. Sempre indica ausência de licença e não inclui ajustes de atualização. Não verifica conta, licença, atualização ou plugin.

Banco/SSH, iCloud opcional e login Microsoft Entra para SQL Server enviam a esses serviços. Senhas e chaves coladas ficam no Keychain; certificados e histórico no dispositivo. Conexões entram no Spotlight local. Live Activity pode mostrar SQL na tela bloqueada salvo Hide Query. Separadamente, Share With App Developers da Apple pode fornecer falhas e estatísticas por App Store Connect. O app não tem coletor de falhas ou biblioteca analítica externa. Veja [iOS](https://docs.tablepro.app/ios/security).

### Linux {#linux-app}

Desde 0.1.0-beta.1, login registra dispositivo conforme [contas](#account). Segredos usam o chaveiro desktop. Atualizações do gerenciador de pacotes seguem seu distribuidor. Nenhum relatório automático de falha.

#### Dados de uso do Linux {#linux-usage-data}

Ativados por padrão desde 0.1.0-beta.1. Desative Share usage data em Preferences > General > Privacy. Direto ao PostHog EU: uso diário com tipos/quantidade de conexões, primeira tentativa/sucesso e consulta por tipo, login/logout, cliques upgrade e perguntas de licença/respostas Buy. Levam IDs, versões, arquitetura, idioma e metadados SDK. PostHog recebe IP e deriva localização. Antes do login, ID aleatório sem perfil; depois, perfil liga uso e compras. Logout redefine ID. Nenhum host, SQL, linha ou credencial. Registro de dispositivo inclui hostname separadamente.

Desligar para novos envios. Pedido em andamento pode terminar. Não exclui eventos anteriores nem interrompe conta e análise do servidor. Veja [retenção](#retention), [direitos](#rights) e [inventário](https://docs.tablepro.app/account/usage-data).

<span id="mac-third-parties"></span>

## Serviços escolhidos {#integrations}

Provedores de banco, SSH e proxy recebem tráfego solicitado diretamente. Serviços de login recebem autenticação quando configurados. Apple Maps fornece mapas; DuckDB extensões usadas. Helpers baixados de conexão/IA contatam provedores. Seus termos se aplicam.

### iCloud e Handoff {#icloud}

iCloud Sync opcional guarda conexões, grupos, tags, ajustes, consultas e perfis SSH no CloudKit privado. No Mac, também sincroniza favoritos e pastas de tabelas e bancos de dados, além de nomes, usuários e modos de senha dos perfis de credenciais, nunca a senha do perfil. Apple hospeda; não podemos ler. Sincronizar senhas é opção separada, desligada, pelo iCloud Keychain com criptografia ponta a ponta. No Mac inclui outros segredos gravados ali, como chaves IA e licenças antigas. Tokens de conta nunca sincronizam. Mac exige Pro ou Team; iOS é grátis. Handoff passa ID conexão e tabela, ou nome/host sem tabela, entre dispositivos Apple, sem credenciais. Veja [controles](https://docs.tablepro.app/account/sync).

### IA e ferramentas externas {#ai-tools}

IA envia direto ao provedor ou modelo local escolhido. Pode enviar prompts, esquema, SQL e conversa. Anexar linhas da grade vem desligado. Resultados de ferramenta de consulta autorizada também entram na conversa e chegam ao provedor, independentemente da opção. GitHub Copilot baixa helper do npm e inicia com Send telemetry to GitHub ativado.

MCP vem desligado e não inicia assim, nem via bridge ou pareamento. Ligado, clientes autenticados pedem dados dentro das permissões. Cliente IA pode enviar resultados ao próprio serviço. Servidores MCP externos recebem argumentos aprovados. Veja [controles IA/MCP](https://docs.tablepro.app/account/privacy#ai).

## Sites e armazenamento do navegador {#website}

Servidor e Cloudflare recebem IP, user agent e páginas. Cloudflare Web Analytics conta visitas, referências, tempos, categorias navegador/sistema/dispositivo e países sem armazenamento ou fingerprint. O interesse legítimo é entender e manter o site.

Google Analytics carrega em Consent Mode. Antes de Allow, envia sinal sem cookie ou ID salvo. Consentimento ativa cookies e medida de visitas, downloads e checkout. Armazenamento publicitário, personalização e dados de anúncio são sempre negados. Google diz que GA4 não guarda IP.

Crisp carrega em todo site/portal como em [suporte](#support). Apontar ou tabular para Buy carrega script {merchant} do jsDelivr, que recebe IP/navegador; clicar abre checkout. Iniciar formulário carrega Turnstile contra abuso, interesse legítimo. País/fuso sugerem idioma e desconto regional por interesse legítimo; pedidos omitem cookies e respostas não ficam na página.

A primeira visita cria `tablepro:attribution` por 90 dias: tags/referência, página inicial e data. No checkout, servidor passa origem a {merchant} como metadados, guarda no pedido e envia ao PostHog com checkout/pagamento. Página/data não ficam. A base é interesse legítimo em medir fontes de compra. Pedidos públicos de newsletter, compra e desconto omitem credenciais e não criam cookie do portal. O portal não executa script analítico, mas o servidor envia eventos.

### Documentação {#docs}

Mintlify hospeda docs.tablepro.app e recebe IP e dados do navegador a cada página. A contagem de estrelas envia o mesmo ao GitHub. O PostHog, na UE, conta as visitas aos docs. Lá ele não usa cookies nem guarda ID no seu navegador. Ele usa IP e dados do navegador para distinguir as visitas de um mesmo dia. Nosso interesse legítimo é saber quais páginas são usadas.

### Cookies e armazenamento {#cookies}

Cloudflare Web Analytics não guarda nada no navegador. Páginas públicas não criam cookies próprios. Prazos são separados da retenção dos provedores. Armazenamento necessário mantém login ou escolha; consentimento e interesses estão descritos aqui.

| Nome/serviço | Finalidade e início | Prazo e controle |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | Google Analytics após consentir | Até 2 anos; recusar exclui |
| `tablepro:analytics-consent` | Escolha necessária, separada site/docs | Até limpar |
| `tablepro:attribution` | Fonte inicial enviada ao checkout; interesse legítimo | 90 dias |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | Aparência, idiomas escolhidos/recusados, aviso fechado, método de instalação no Linux escolhido; interesse legítimo | Até limpar; tema portal separado |
| `mintlify_anonymous_id` | ID docs após consentir lá | Até limpar ou recusar |
| Cookies `crisp-client/` | Continuidade do chat após carregar em toda página; interesse legítimo | 6 meses, renovados ao voltar |
| `__Host-tp_session` | Login necessário no portal | 30 dias autenticado; até 10 minutos durante login; sair exclui |
| `locale`, `context`, `sign-in-return-to` | Idioma, vista Personal/equipe e retorno; interesse legítimo | Dois primeiros até limpar; retorno 15 minutos |

Mude o consentimento com Cookie settings no rodapé ou aqui:

<cookie-settings></cookie-settings>

## Destinatários {#sharing}

| Destinatário | Dados e finalidade |
| --- | --- |
| [OVH]({ovhPrivacy}) | Servidor, registros do serviço, dados do TablePro Sync e relatórios de Macs de equipes do OSMates |
| [Cloudflare]({cloudflarePrivacy}) | DNS/proxy, R2/backups, documentos de instituições de ensino aguardando análise, Turnstile, Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | E-mail Amazon SES, entrega e interação; links CloudFront, eventos SNS/SQS; KMS assina direitos e arquivos de ativação do OSMates |
| [PostHog EU]({posthogPrivacy}) | Análise app/servidor/docs; IDs sem nomes/e-mails; pedidos diretos com IP; eventos do servidor indicam TablePro ou OSMates |
| [{merchant}]({merchantPrivacy}) | Merchant of record independente; checkout, cobrança e compras; vende TablePro e OSMates |
| [Crisp]({crispPrivacy}) | Chat, navegador/páginas e identidade da conta autenticada; produto nos chats do portal |
| [Google]({googlePrivacy}) | Análise site; login escolhido |
| [Mintlify]({mintlifyPrivacy}) | Hospedagem docs |
| [GitHub]({githubPrivacy}) | Downloads, atualizações, plugins, estrelas, issues públicas e login opcional |
| [Apple]({applePrivacy}) | Login opcional; serviços/diagnósticos em apps/integrações |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | Instalações, atualizações, relatórios de uso e diagnósticos da Microsoft Store descritos em apps |
| [jsDelivr]({jsdelivrPrivacy}) | Script checkout com IP/navegador |

Membros recebem conteúdo e dados conforme a função. Integrações recebem o que você envia. Não vendemos dados nem compartilhamos para publicidade. Outras divulgações só por exigência legal. Políticas próprias dos provedores também valem.

## Locais de tratamento {#transfers}

OVH e Amazon SES ficam em Singapura (`ap-southeast-1` para SES). As chaves do AWS KMS que assinam os direitos do OSMates também. PostHog na UE; Crisp tem sede na França. {publisherName} opera do Vietnã. Provedores dos EUA, incluindo {merchant}, Google, GitHub, Cloudflare, Amazon Web Services e Mintlify, processam nos EUA. Armazenamento/backups podem envolver outros países. Garantias EEE/Reino Unido usam cláusulas contratuais padrão ou mecanismos aprovados dos provedores; Google também usa EU-US Data Privacy Framework. Peça informações em [contato](#controller).

## Retenção {#retention}

Não fixamos limite onde indicado. Excluir conta não exclui PostHog ou Crisp. Escreva via [contato](#controller) para exclusão nesses provedores mediante solicitação.

| Registros | Retenção e exclusão |
| --- | --- |
| Análise PostHog | Sem limite definido. Desligar deixa eventos anteriores. Solicite exclusão. |
| Jobs e logs servidor | Jobs mantêm relatórios durante envio/tentativas. Logs servem à segurança/diagnóstico. Sem limite geral; nenhuma promessa de zero cópias. |
| Dispositivos | Inclusive removidos, até excluir conta |
| Conta e auditoria | Conta, acessos, dispositivos, registros de arquivos de ativação, licenças e vínculos removidos. Vale para os dois produtos e para o ID anterior de uma conta OSMates transferida. Auditoria fica sem limite; campos e-mail e IP/user agent do autor removidos, mas endereços em texto livre podem ficar. |
| Pedidos e avisos provedores | Pedidos fiscais/contábeis sem limite. Vínculos conta/e-mail removidos. Eventos {merchant}, Amazon SES e Apple ficam; dados pessoais de compra e destinatário/interação de e-mail são limpos para a conta excluída. |
| TablePro Sync | Registros sincronizados e histórico de consultas ficam até você excluí-los, redefinir suas chaves ou excluir a conta, inclusive após o fim do plano. Item excluído deixa um marcador sem o conteúdo, para que seus outros dispositivos também o excluam. Uma redefinição de chaves que começa sem dados exclui seus registros sincronizados e histórico. Excluir a conta os exclui imediatamente, com suas chaves e dispositivos; suas alterações na biblioteca de uma equipe ficam com a equipe sem seu nome. Backups mantêm cópias anteriores. |
| Team Library | Item excluído mantém última versão para sync. Exclusão normal de equipe remove biblioteca após 30 dias, restaurável antes. Excluir conta do único proprietário remove ambos imediatamente. Fim da licença não exclui. |
| Links compartilhados | Um link fica até sua data de término ou até ser revogado. Revogar um resultado exclui suas linhas imediatamente, salvo se houver uma denúncia aberta sobre o link. O restante, incluindo o SQL, é excluído após 7 dias. Um link expirado é excluído com suas linhas 7 dias após expirar. Um link que removemos é excluído após 180 dias. Denúncias são excluídas com o link. Excluir a conta de quem criou o link o exclui imediatamente. Os links de uma equipe excluída param de funcionar imediatamente e são excluídos com a equipe. Backups mantêm cópias anteriores. |
| Relatórios de Macs do OSMates | Um relatório por Mac, substituído a cada novo, com a hora em que chegou. Excluído quando um proprietário ou administrador da equipe remove o Mac ou desativa os relatórios, quando o membro sai da conta ou perde o assento, quando o plano da equipe não inclui mais relatórios ou o perfil nomeia outra equipe, e quando a conta ou a equipe é excluída. Um registro de cada exclusão (IDs do dispositivo e da equipe, motivo e hora) fica sem prazo, para que uma restauração exclua o relatório de novo. Backups guardam cópias anteriores. |
| Autenticação | Links/códigos expiram em 15 minutos, excluídos 7 dias depois. Sessões 30 dias. Tokens expiram 90 dias após uso, excluídos 30 depois. Jobs e-mail guardam texto claro até limpeza: um dia após enviar ou 7 após desistir. |
| Newsletter | Novos endereços não confirmados após 30 dias. Confirmados/migrados até solicitação ou exclusão da conta com o endereço. Cancelar mantém endereço marcado cancelado. |
| Supressão | Endereços com falhas/denúncias e primeiras/últimas datas ficam após excluir conta/inscrição para impedir envios. Sem limite. |
| Google Analytics | Dados de usuário/evento: 2 meses; relatórios totais padrão separados |
| Cloudflare Web Analytics | Totais dos últimos seis meses disponíveis |
| Suporte | Crisp e caixa postal até excluir, também a pedido. Sem limite. |
| Pro para estudantes e professores | Um documento da instituição é excluído quando decidimos sobre ele, ou 14 dias após o envio se ninguém o analisou, e nunca entra em backups. O registro da decisão (nome, instituição, função, faixa etária, hash da matrícula, impressão digital do documento, país da solicitação, consentimento e decisão) fica até 12 meses após o fim da Licença concedida, ou 12 meses após uma recusa, e é excluído com a conta. A faixa etária fica até a exclusão da conta. |
| Backups e arquivo migração | Sem limite. Excluir conta não remove cópias. Base antiga completa contém nomes/e-mails, licenças, pedidos, equipes, nomes de dispositivos, inscritos, beta, e-mails, relatórios de uso e logs de licença com IP. O banco de contas anterior do OSMates é excluído 14 dias após a mudança das contas; uma cópia final fica com os backups. |

## Escolhas e direitos {#rights}

Use interruptores, Cookie settings do site e cancelamento newsletter. Retirar consentimento vale para o futuro sem invalidar tratamento anterior. Opções não excluem dados antigos ou param análise servidor. Em [Settings do portal]({account}), exporte ou exclua conta; não cobre todos os registros retidos. A exportação deixa de fora os dados do TablePro Sync, que seus dispositivos guardam.

Conforme residência, solicite acesso, correção, exclusão, restrição, portabilidade ou oposição ao interesse legítimo. Sem conta: escreva em [contato](#controller). Podemos pedir detalhes para encontrar registros, como ID instalação. Nunca envie chave de licença em texto claro por e-mail. Respondemos em um mês. Você pode reclamar à autoridade de proteção de dados. Obrigações legais podem limitar exclusão.

### Direitos regionais {#regional-rights}

**Residentes da Califórnia.** A California Consumer Privacy Act dá o direito de saber quais informações pessoais coletamos, pedir sua exclusão, recusar sua venda e não receber tratamento diferente por exercer esses direitos. Não vendemos informações pessoais.

## Crianças {#children}

As contas TablePro são para pessoas com 13 anos ou mais. Com menos de 18 anos, ou abaixo da maioridade onde você mora, seu pai, sua mãe ou seu responsável legal precisa concordar, como dizem os [termos](/pt-BR/terms#account). O Pro para estudantes e professores pergunta primeiro sua faixa etária, guarda só essa faixa, recusa menores de 13 anos e só aceita documento da instituição a partir dos 16. Se acreditar que uma criança com menos de 13 anos nos forneceu dados pessoais, entre em contato e os excluiremos.

## Segurança {#security}

Os serviços usam HTTPS. O TablePro Sync criptografa tudo o que sincroniza, e a Team Library criptografa senhas, no seu dispositivo antes que saiam dele. Contas não têm senhas. Credenciais e tokens API de equipe são hashes, salvo job e-mail temporário em [retenção](#retention). Acesso limitado a {publisherName} e [destinatários](#sharing). Nenhum sistema é perfeitamente seguro. Informe vulnerabilidades na [página segurança](/pt-BR/security#report).

## Mudanças {#changes}

A página mostra a última atualização. Versões anteriores ficam no [histórico público do repositório web]({webGithub}/commits/main/resources/data/legal/en/privacy.md). Atualizamos antes de novas finalidades, avisamos diretamente quando a lei exige e pedimos novo consentimento quando necessário.
