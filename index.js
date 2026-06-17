const express = require('express');
const fetch = require('node-fetch');
const app = express();

app.get('/proxy', async (req, res) => {
  const path = req.query.path || 'comandos.json';
  const url = `https://energia-remota-default-rtdb.firebaseio.com/${path}`;
  try {
    const response = await fetch(url);
    const data = await response.json();
    res.json(data);
  } catch (error) {
    res.status(500).json({ error: 'Error' });
  }
});

app.listen(3000, () => console.log('Proxy activo'));
