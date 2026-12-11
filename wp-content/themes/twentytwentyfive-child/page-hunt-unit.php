<?php
/*
Template Name: HUNT
*/
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="color-scheme" content="dark">
  <meta name="theme-color" content="#0b0b0c">
  <title>HUNT UNIT // Bot Discord</title>
  <meta name="description" content="Présentation et architecture de H.U.N.T — UNIT : pourquoi et comment ce bot Discord modulaire (Node.js 20, Discord Components V2, Docker) a été pensé différemment des bots publics.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"></noscript>
  <link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/Projets/HUNT.css?v=<?php echo esc_attr( filemtime( get_stylesheet_directory() . '/Projets/HUNT.css' ) ); ?>">
</head>
<body <?php body_class(); ?>>

  <!-- En-tête -->
  <header class="header-hunt">
    <div class="container header-hunt-bar">
      <div class="header-logo-group">
        <a class="header-logo-vena" href="<?php echo esc_url( home_url( '/' ) ); ?>">VENA</a>
        <span class="header-logo-sep">/</span>
        <a class="header-logo-hunt" href="#">H.U.N.T — UNIT</a>
      </div>

      <nav class="nav-hunt">
        <a href="#philosophie">Philosophie</a>
        <a href="#code">Code &amp; Diffs</a>
        <a href="#architecture">Architecture</a>
        <a href="#fonctions">Fonctions</a>
        <a href="#deploiement">Open-Source</a>
      </nav>

      <div class="header-actions">
        <a class="btn btn-primary" href="https://github.com/VenaticTundra22/H.U.N.T---UNIT" target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-github"></i> GitHub
        </a>
      </div>
    </div>
  </header>

  <main>

    <!-- Première partie : Présentation & Fiche technique -->
    <section class="hero-section">
      <div class="container hero-grid">

        <div class="hero-content">
          <div class="hero-eyebrow">Bot Discord — Projet Personnel</div>
          <h1>H.U.N.T <span>— UNIT</span></h1>
          <div class="hero-subtitle">Helper Unit for Network Tasks</div>

          <div class="hero-text">
            <p>
              <strong>H.U.N.T</strong> est né d'un besoin simple : avoir un bot Discord qui fait exactement ce que je veux
              et de la manière dont je le veux, sans dépendre de bots tiers. Entre les bots payants qui brident les fonctions
              les plus utiles et les bots gratuits qui ajoutent des dizaines de commandes superflues, aucun ne répondait
              vraiment à mes besoins.
            </p>
            <p>
              Développé sur mon temps libre, ce bot se place comme le complément direct
              aux bots déjà installés comme DraftBot ou MEE6. Je n'ai pas l'ambition de le déployer publiquement : il tourne
              en privé pour mon serveur et mon cercle proche, mais l'intégralité de son code est partagée en open-source sur GitHub.
            </p>
          </div>

          <div class="hero-actions">
            <a class="btn btn-primary" href="https://github.com/VenaticTundra22/H.U.N.T---UNIT" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-github"></i> Code source GitHub
            </a>
            <a class="btn btn-outline" href="https://github.com/VenaticTundra22/H.U.N.T---UNIT/blob/main/README.md" target="_blank" rel="noopener noreferrer">
              <i class="fa-regular fa-file-lines"></i> Guide technique (readme.md)
            </a>
          </div>
        </div>

        <aside class="spec-card">
          <div class="spec-card-top">
            <div class="spec-avatar">
              <img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/bot-discord-208.webp" width="52" height="52" alt="Avatar H.U.N.T - UNIT">
            </div>
            <div>
              <div class="spec-bot-name">H.U.N.T - UNIT#7184 <span class="spec-badge">APP</span></div>
              <div class="spec-status"><span class="spec-status-dot"></span> Instance privée (non déployée publiquement)</div>
            </div>
          </div>

          <ul class="spec-list">
            <li class="spec-row"><span class="spec-key">Environnement</span><span>Node.js 20 (Alpine)</span></li>
            <li class="spec-row"><span class="spec-key">Librairie</span><span>discord.js v14.27</span></li>
            <li class="spec-row"><span class="spec-key">Protocole UI</span><span>Discord Components V2</span></li>
            <li class="spec-row"><span class="spec-key">Base de données</span><span>Aucune (100 % en RAM)</span></li>
            <li class="spec-row"><span class="spec-key">Hébergement</span><span>Docker non-root (512 Mo max)</span></li>
            <li class="spec-row"><span class="spec-key">Licence</span><span>MIT (Open-Source)</span></li>
          </ul>
        </aside>

      </div>
    </section>

    <!-- Section 01 : Philosophie & Comparaison -->
    <section class="section-block" id="philosophie">
      <div class="container">
        <div class="section-eyebrow">01 // Philosophie &amp; Positionnement</div>
        <h2 class="section-title">Comment H.U.N.T a été pensé par rapport aux autres bots</h2>
        <p class="section-lead">
          La plupart des serveurs Discord doivent jongler entre plusieurs bots gratuits bridés ou payer un abonnement mensuel juste pour
          avoir des messages propres. H.U.N.T prend le contre-pied en se concentrant uniquement sur ce que les bots généralistes brident ou font mal.
        </p>

        <div class="philosophy-grid">
          <div class="philo-card philo-card--negative">
            <div class="philo-card-header">
              <h3>Les bots publics généralistes</h3>
              <span class="diff-pill-del">- Approche Standard</span>
            </div>
            <p>Des bots comme MEE6, Carl-bot ou DraftBot sont très bons pour les niveaux ou la modération de base, mais leur fonctionnement public impose vite des limites :</p>
            <ul class="philo-list philo-list--del">
              <li>- Envoi de multi-embeds ou personnalisation avancée bloqués derrière un abonnement payant</li>
              <li>- Interfaces figées basées sur les anciens Embeds V1 avec tous les boutons empilés en bas</li>
              <li>- Permissions Administrateur et Intents globaux exigés en permanence sur le serveur</li>
              <li>- Sauvegardes de serveur stockées sur leurs propres bases de données externes</li>
            </ul>
          </div>

          <div class="philo-card philo-card--positive">
            <div class="philo-card-header">
              <h3>L'approche H.U.N.T — UNIT</h3>
              <span class="diff-pill-add">+ Sur-Mesure</span>
            </div>
            <p>H.U.N.T ne cherche pas à refaire un système d'XP inutile : il vient <strong>compléter</strong> les bots existants avec des commandes soignées, gratuites et totalement maîtrisées :</p>
            <ul class="philo-list philo-list--add">
              <li>+ Constructeur multi-embeds (/builder) avec message d'en-tête et prévisualisation en direct</li>
              <li>+ Utilisation des nouveaux Discord Components V2 (Container, Section, ButtonAccessory)</li>
              <li>+ Un seul Intent activé (Guilds) : le bot ne lit ni les messages ni l'activité des membres</li>
              <li>+ Sauvegarde et restauration sélective en fichier .json généré en mémoire vive (0 base de données)</li>
            </ul>
          </div>
        </div>

        <div class="comparison-table-wrap">
          <table class="comparison-table">
            <thead>
              <tr>
                <th>Critère</th>
                <th>Bots Publics (MEE6, Carl-bot, etc.)</th>
                <th>H.U.N.T — UNIT (Instance Privée)</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Rôle sur le serveur</td>
                <td class="cell-bad">- Usine à gaz « tout-en-un » avec options payantes</td>
                <td class="cell-good">+ Complément ciblé, zéro fonction inutile</td>
              </tr>
              <tr>
                <td>Rendu des panneaux &amp; rôles</td>
                <td class="cell-bad">- Embed classique + grille de boutons entassés en bas</td>
                <td class="cell-good">+ Discord Components V2 : bouton aligné en face de chaque rôle</td>
              </tr>
              <tr>
                <td>Sauvegarde de serveur</td>
                <td class="cell-bad">- Stockée chez un tiers, restauration globale rigide</td>
                <td class="cell-good">+ Fichier .json téléchargeable et modifiable + import sélectif</td>
              </tr>
              <tr>
                <td>Confidentialité &amp; Intents</td>
                <td class="cell-bad">- Guilds + GuildMembers + GuildMessages + MessageContent</td>
                <td class="cell-good">+ GatewayIntentBits.Guilds uniquement</td>
              </tr>
              <tr>
                <td>Hébergement</td>
                <td class="cell-bad">- Mutualisé sur des milliers de serveurs</td>
                <td class="cell-good">+ Conteneur Docker isolé (Node 20 Alpine, 512 Mo RAM max)</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- Section 02 : Comparatifs de code (Rouge / Vert) -->
    <section class="section-block" id="code">
      <div class="container">
        <div class="section-eyebrow">02 // Sous le capot (Git Diff)</div>
        <h2 class="section-title">Choix techniques : Code classique vs Code H.U.N.T</h2>
        <p class="section-lead">
          Voici comment le bot a été codé concrètement par rapport aux bots traditionnels.
          Les lignes sur <span class="diff-pill-del">fond rouge (-)</span> montrent l'approche classique et celles sur <span class="diff-pill-add">fond vert (+)</span> le code réel de H.U.N.T.
        </p>

        <div class="diff-showcase-list">

          <!-- Diff 1 -->
          <article class="diff-case">
            <div class="diff-explanation">
              <div class="diff-step-tag"><span>DIFF #01</span> Interface Utilisateur</div>
              <h3>Des Embeds classiques aux nouveaux Discord Components V2</h3>
              <p>Sur la plupart des bots, un panneau de rôles (<span class="inline-code">/reactionrole</span>) affiche un bloc de texte en haut, puis une rangée de boutons en bas. L'utilisateur doit chercher quel bouton correspond à quelle ligne.</p>
              <p>Avec <strong>discord.js v14.27</strong>, H.U.N.T utilise les <strong>Components V2</strong> (<span class="inline-code">ContainerBuilder</span> et <span class="inline-code">SectionBuilder</span>) : chaque rôle a sa propre ligne avec sa description à gauche et son bouton directement aligné à droite.</p>
            </div>

            <div class="gh-code-box">
              <div class="gh-code-header">
                <span class="gh-file-path"><i class="fa-regular fa-file-code"></i> commands/reactionrole.js</span>
                <div class="gh-diff-stat"><span class="add-count">+13</span><span class="del-count">-6</span></div>
              </div>
              <pre class="gh-code-body">
<span class="line-del">- // Approche classique : texte et boutons séparés</span>
<span class="line-del">- const embed = new EmbedBuilder()</span>
<span class="line-del">-   .setTitle(config.title)</span>
<span class="line-del">-   .setDescription(config.roles.map(r =&gt; r.description).join('\n'));</span>
<span class="line-del">- const row = new ActionRowBuilder().addComponents(roleButtons);</span>
<span class="line-del">- await interaction.reply({ embeds: [embed], components: [row] });</span>
<span class="line-add">+ // Approche H.U.N.T : Components V2 (texte à gauche, bouton à droite)</span>
<span class="line-add">+ const container = new ContainerBuilder().setAccentColor(color);</span>
<span class="line-add">+ for (const role of config.roles) {</span>
<span class="line-add">+   container.addSectionComponents(</span>
<span class="line-add">+     new SectionBuilder()</span>
<span class="line-add">+       .addTextDisplayComponents(new TextDisplayBuilder().setContent(role.desc))</span>
<span class="line-add">+       .setButtonAccessory(btn)</span>
<span class="line-add">+   );</span>
<span class="line-add">+ }</span>
<span class="line-add">+ await interaction.reply({</span>
<span class="line-add">+   components: [container],</span>
<span class="line-add">+   flags: [MessageFlags.IsComponentsV2],</span>
<span class="line-add">+ });</span></pre>
            </div>
          </article>

          <!-- Diff 2 -->
          <article class="diff-case">
            <div class="diff-explanation">
              <div class="diff-step-tag"><span>DIFF #02</span> Architecture Modulaire</div>
              <h3>Chargement automatique des commandes dans <span class="inline-code">index.js</span></h3>
              <p>Beaucoup de bots deviennent difficiles à maintenir parce que chaque nouvelle commande oblige à modifier plusieurs fichiers et à rallonger un gros bloc <span class="inline-code">if / switch</span> dans le fichier principal.</p>
              <p>Dans H.U.N.T, <strong>on ne touche jamais à <span class="inline-code">index.js</span></strong> pour ajouter une commande. Il scanne le dossier <span class="inline-code">/commands</span> au démarrage, vérifie que chaque fichier exporte <span class="inline-code">{ definition, handleInteraction }</span>, et synchronise tout seul les commandes auprès de l'API Discord.</p>
            </div>

            <div class="gh-code-box">
              <div class="gh-code-header">
                <span class="gh-file-path"><i class="fa-regular fa-file-code"></i> index.js</span>
                <div class="gh-diff-stat"><span class="add-count">+11</span><span class="del-count">-6</span></div>
              </div>
              <pre class="gh-code-body">
<span class="line-del">- // Routage manuel à modifier à chaque nouvelle commande</span>
<span class="line-del">- client.on('interactionCreate', async (interaction) =&gt; {</span>
<span class="line-del">-   if (interaction.commandName === 'help') return handleHelp(interaction);</span>
<span class="line-del">-   if (interaction.commandName === 'embed') return handleEmbed(interaction);</span>
<span class="line-del">-   if (interaction.commandName === 'clear') return handleClear(interaction);</span>
<span class="line-del">- });</span>
<span class="line-add">+ // Auto-chargement de chaque fichier /commands/*.js</span>
<span class="line-add">+ for (const file of commandFiles) {</span>
<span class="line-add">+   const cmd = require(path.join(commandsDir, file));</span>
<span class="line-add">+   if (!cmd.definition || !cmd.handleInteraction) continue;</span>
<span class="line-add">+   commandModules.set(cmd.definition.name, cmd);</span>
<span class="line-add">+ }</span>
<span class="line-add">+ // Synchronisation auto : instantanée en DEV (GUILD_ID) ou globale en PROD</span>
<span class="line-add">+ const route = GUILD_ID</span>
<span class="line-add">+   ? Routes.applicationGuildCommands(client.user.id, GUILD_ID)</span>
<span class="line-add">+   : Routes.applicationCommands(client.user.id);</span>
<span class="line-add">+ await rest.put(route, { body: commandsJSON });</span></pre>
            </div>
          </article>

          <!-- Diff 3 -->
          <article class="diff-case">
            <div class="diff-explanation">
              <div class="diff-step-tag"><span>DIFF #03</span> Zéro Base de Données</div>
              <h3>Sauvegardes de serveur : Fichier JSON en RAM vs Stockage externe</h3>
              <p>Les bots de sauvegarde classiques stockent la configuration de votre serveur (rôles, salons, permissions) sur leur propre base de données et restaurent tout d'un bloc sans vous laisser la main.</p>
              <p>Avec <span class="inline-code">/sauvegarder-serveur</span> et <span class="inline-code">/importer-serveur</span>, H.U.N.T génère un fichier <span class="inline-code">.json</span> directement en mémoire vive (<span class="inline-code">Buffer.from()</span>) et l'envoie en message éphémère à l'administrateur. Rien n'est conservé côté serveur, et le fichier JSON peut être modifié à la main avant d'être réimporté.</p>
            </div>

            <div class="gh-code-box">
              <div class="gh-code-header">
                <span class="gh-file-path"><i class="fa-regular fa-file-code"></i> commands/sauvgarder serveur.js</span>
                <div class="gh-diff-stat"><span class="add-count">+10</span><span class="del-count">-3</span></div>
              </div>
              <pre class="gh-code-body">
<span class="line-del">- // Bots publics : sauvegarde stockée sur une base de données tierce</span>
<span class="line-del">- await ExternalCloudDB.saveGuildSnapshot(interaction.guild.id, backupData);</span>
<span class="line-del">- await interaction.reply('Sauvegarde stockée sur nos serveurs.');</span>
<span class="line-add">+ // Approche H.U.N.T : génération en RAM &amp; envoi éphémère (0 stockage serveur)</span>
<span class="line-add">+ const jsonString = JSON.stringify(backupData, null, 2);</span>
<span class="line-add">+ const buffer = Buffer.from(jsonString, 'utf-8');</span>
<span class="line-add">+ const attachment = new AttachmentBuilder(buffer, {</span>
<span class="line-add">+   name: `backup-${safeGuildName}-${Date.now()}.json`,</span>
<span class="line-add">+ });</span>
<span class="line-add">+ await interaction.editReply({</span>
<span class="line-add">+   files: [attachment],</span>
<span class="line-add">+   flags: [MessageFlags.IsComponentsV2, MessageFlags.Ephemeral],</span>
<span class="line-add">+ });</span></pre>
            </div>
          </article>

        </div>
      </div>
    </section>

    <!-- Section 03 : Arborescence & Conteneurisation -->
    <section class="section-block" id="architecture">
      <div class="container">
        <div class="section-eyebrow">03 // Arborescence &amp; Conteneurisation</div>
        <h2 class="section-title">Structure du projet &amp; isolation Docker</h2>
        <p class="section-lead">
          Le dépôt est organisé pour pouvoir créer une nouvelle commande en quelques minutes à partir du dossier <span class="inline-code">/templates</span>,
          tout en tournant dans un conteneur Alpine léger et sécurisé.
        </p>

        <div class="arch-grid">
          <div class="repo-tree-card">
            <div class="gh-code-header">
              <span class="gh-file-path"><i class="fa-solid fa-folder-tree"></i> VenaticTundra22/H.U.N.T---UNIT</span>
              <span>main</span>
            </div>
            <ul class="repo-tree-list">
              <li class="repo-tree-row"><span><i class="fa-solid fa-folder"></i> commands/</span><span class="tree-desc">Les commandes slash (1 fichier = 1 commande)</span></li>
              <li class="repo-tree-row"><span><i class="fa-solid fa-folder"></i> templates/</span><span class="tree-desc">3 modèles prêts à copier (simple, buttons, modal)</span></li>
              <li class="repo-tree-row"><span><i class="fa-solid fa-folder"></i> utils/</span><span class="tree-desc">Fonctions partagées (embedHelper.js, validateColor)</span></li>
              <li class="repo-tree-row"><span><i class="fa-brands fa-js"></i> index.js</span><span class="tree-desc">Point d'entrée (chargement auto &amp; routage global)</span></li>
              <li class="repo-tree-row"><span><i class="fa-brands fa-docker"></i> Dockerfile</span><span class="tree-desc">Image Node 20 Alpine (utilisateur non-root node)</span></li>
              <li class="repo-tree-row"><span><i class="fa-solid fa-cubes"></i> docker-compose.yml</span><span class="tree-desc">Limites CPU (0.50) / RAM (512M) &amp; no-new-privileges</span></li>
              <li class="repo-tree-row"><span><i class="fa-regular fa-file-lines"></i> README.md</span><span class="tree-desc">Documentation complète &amp; guide Components V2</span></li>
            </ul>
          </div>

          <div class="gh-code-box">
            <div class="gh-code-header">
              <span class="gh-file-path"><i class="fa-brands fa-docker"></i> Dockerfile &amp; docker-compose.yml</span>
              <div class="gh-diff-stat"><span class="add-count">+9</span><span class="del-count">-4</span></div>
            </div>
            <pre class="gh-code-body">
<span class="line-del">- # Conteneur Node par défaut (lourd, exécution en root, RAM non bornée)</span>
<span class="line-del">- FROM node:latest</span>
<span class="line-del">- RUN npm install</span>
<span class="line-del">- CMD ["node", "index.js"]</span>
<span class="line-add">+ # Image Alpine minimale, dépendances prod uniquement &amp; utilisateur non-root</span>
<span class="line-add">+ FROM node:20-alpine</span>
<span class="line-add">+ ENV NODE_ENV=production</span>
<span class="line-add">+ COPY --chown=node:node package*.json ./</span>
<span class="line-add">+ RUN npm install --omit=dev</span>
<span class="line-add">+ COPY --chown=node:node . .</span>
<span class="line-add">+ USER node</span>
<span class="line-add">+ CMD ["node", "--max-old-space-size=256", "index.js"]</span>
<span class="line-add">+ # + security_opt: [no-new-privileges:true] (0.50 CPU / 512M max)</span></pre>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 04 : Fonctions du bot -->
    <section class="section-block" id="fonctions">
      <div class="container">
        <div class="section-eyebrow">04 // Fonctions du bot</div>
        <h2 class="section-title">Les commandes disponibles</h2>
        <p class="section-lead">Chaque fonction répond à un besoin concret d'administration ou de mise en forme sur le serveur.</p>

        <div class="functions-grid">
          <?php echo do_shortcode( '[hunt_commandes]' ); ?>
        </div>
      </div>
    </section>

    <!-- Section 05 : Open-Source & Auto-hébergement -->
    <section class="section-block" id="deploiement">
      <div class="container">
        <div class="section-eyebrow">05 // Code Open-Source (MIT)</div>
        <h2 class="section-title">Récupérer le code ou lancer votre propre instance</h2>

        <div class="deploy-grid">
          <div class="deploy-card">
            <div>
              <h3>Pourquoi partager le code plutôt qu'un lien d'invitation ?</h3>
              <p style="margin-top: 0.65rem;">
                Garder mon instance de <strong>H.U.N.T — UNIT</strong> privée m'évite d'avoir à gérer de l'hébergement à grande échelle.
                En contrepartie, tout le projet est ouvert sous licence <strong>MIT</strong> :
                vous pouvez cloner le dépôt pour héberger votre propre bot en quelques secondes avec Docker, ou simplement piocher
                dans les commandes et les templates pour vos propres projets.
              </p>
            </div>
            <div class="deploy-actions">
              <a class="btn btn-primary" href="https://github.com/VenaticTundra22/H.U.N.T---UNIT" target="_blank" rel="noopener noreferrer">
                <i class="fa-brands fa-github"></i> Voir le dépôt GitHub
              </a>
              <a class="btn btn-outline" href="https://github.com/VenaticTundra22/H.U.N.T---UNIT/blob/main/README.md" target="_blank" rel="noopener noreferrer">
                <i class="fa-regular fa-file-lines"></i> Lire le README.md
              </a>
            </div>
          </div>

          <div class="gh-code-box">
            <div class="gh-code-header">
              <span class="gh-file-path"><i class="fa-solid fa-terminal"></i> Déploiement rapide avec Docker Compose</span>
              <span>bash</span>
            </div>
            <pre class="gh-code-body">
<span class="line-comment"># 1. Cloner le dépôt et préparer la configuration</span>
<span>$ git clone https://github.com/VenaticTundra22/H.U.N.T---UNIT.git</span>
<span>$ cd H.U.N.T---UNIT &amp;&amp; cp .env.example .env</span>

<span class="line-comment"># 2. Renseigner DISCORD_TOKEN dans .env puis lancer le conteneur</span>
<span class="line-add">+ docker compose up -d --build</span></pre>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- Pied de page -->
  <footer class="footer-hunt">
    <div class="container footer-hunt-bar">
      <div class="header-logo-group footer-brand">
        <a class="header-logo-vena" href="<?php echo esc_url( home_url( '/' ) ); ?>">VENA</a>
        <span class="header-logo-sep">/</span>
        <a class="header-logo-hunt" href="#">H.U.N.T — UNIT</a>
      </div>

      <nav class="footer-links">
        <a href="#philosophie">Philosophie</a>
        <a href="#code">Code &amp; Diffs</a>
        <a href="#architecture">Architecture</a>
        <a href="#fonctions">Fonctions</a>
        <a href="#deploiement">Open-Source</a>
      </nav>

      <span class="footer-copy">
        &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VenaticTundra22
      </span>
    </div>
  </footer>

</body>
</html>