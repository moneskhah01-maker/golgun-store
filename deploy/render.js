const fs=require("fs");const s=JSON.parse(fs.readFileSync("deploy/secrets.json"));
const salts=s.salts.map(([k,v])=>"define( '"+k+"', '"+v+"' );").join("\n");
fs.mkdirSync("deploy/build",{recursive:true});
fs.writeFileSync("deploy/build/wp-config.php",fs.readFileSync("deploy/wp-config.tpl.php","utf8").replace("__DBPASS__",s.dbpass).replace("__SALTS__",salts));
fs.writeFileSync("deploy/build/golgun-install.php",fs.readFileSync("deploy/installer.tpl.php","utf8").replace("__TOKEN__",s.token).replace("__ADMINPASS__",s.admpass).replace("__ADMINMAIL__","admin@golgun.com"));
console.log("rendered");
