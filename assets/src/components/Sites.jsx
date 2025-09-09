import React, { useState, useEffect } from 'react';
import api from '../services/api';

function Sites() {
  const [sites, setSites] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState(null);
  const [formData, setFormData] = useState({
    name: '',
    url: '',
    server: '',
    responsible_user_id: ''
  });

  useEffect(() => {
    fetchSites();
  }, []);

  const fetchSites = async () => {
    try {
      const response = await api.get('/sites');
      setSites(response.data);
    } catch (error) {
      console.error('Error fetching sites:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      if (editingId) {
        await api.put(`/sites/${editingId}`, formData);
      } else {
        await api.post('/sites', formData);
      }
      setShowForm(false);
      setEditingId(null);
      setFormData({ name: '', url: '', server: '', responsible_user_id: '' });
      fetchSites();
    } catch (error) {
      console.error('Error saving site:', error);
      alert('Erro ao salvar site. Tente novamente.');
    }
  };

  const handleEdit = (site) => {
    setFormData({
      name: site.name,
      url: site.url,
      server: site.server || '',
      responsible_user_id: site.responsible_user_id || ''
    });
    setEditingId(site.id);
    setShowForm(true);
  };

  const handleDelete = async (id) => {
    if (window.confirm('Tem certeza que deseja excluir este site?')) {
      try {
        await api.delete(`/sites/${id}`);
        fetchSites();
      } catch (error) {
        console.error('Error deleting site:', error);
        alert('Erro ao excluir site. Tente novamente.');
      }
    }
  };

  const handleCheckUptime = async (site) => {
    try {
      // You can implement a specific uptime check endpoint
      alert(`Verificando uptime de ${site.name}...`);
      // For now, just refresh the sites list
      fetchSites();
    } catch (error) {
      console.error('Error checking uptime:', error);
    }
  };

  const resetForm = () => {
    setFormData({ name: '', url: '', server: '', responsible_user_id: '' });
    setEditingId(null);
    setShowForm(false);
  };

  const getStatusColor = (status) => {
    switch (status) {
      case 'active': return 'green';
      case 'inactive': return 'red';
      case 'maintenance': return 'orange';
      default: return 'gray';
    }
  };

  const getUptimeColor = (uptime) => {
    switch (uptime) {
      case 'up': return 'green';
      case 'down': return 'red';
      default: return 'gray';
    }
  };

  if (loading) {
    return <div className="loading">Carregando sites...</div>;
  }

  return (
    <div className="sites">
      <div className="page-header">
        <h1>Gestão de Sites</h1>
        <button 
          className="btn btn-primary"
          onClick={() => setShowForm(true)}
        >
          Adicionar Site
        </button>
      </div>

      {showForm && (
        <div className="modal-overlay">
          <div className="modal">
            <div className="modal-header">
              <h2>{editingId ? 'Editar Site' : 'Novo Site'}</h2>
              <button 
                className="close-button"
                onClick={resetForm}
              >
                ×
              </button>
            </div>
            <form onSubmit={handleSubmit} className="form">
              <div className="form-group">
                <label>Nome do Site *</label>
                <input
                  type="text"
                  value={formData.name}
                  onChange={(e) => setFormData({...formData, name: e.target.value})}
                  required
                />
              </div>
              <div className="form-group">
                <label>URL *</label>
                <input
                  type="url"
                  value={formData.url}
                  onChange={(e) => setFormData({...formData, url: e.target.value})}
                  required
                />
              </div>
              <div className="form-group">
                <label>Servidor</label>
                <input
                  type="text"
                  value={formData.server}
                  onChange={(e) => setFormData({...formData, server: e.target.value})}
                  placeholder="Ex: AWS, DigitalOcean, etc."
                />
              </div>
              <div className="form-group">
                <label>ID do Responsável</label>
                <input
                  type="number"
                  value={formData.responsible_user_id}
                  onChange={(e) => setFormData({...formData, responsible_user_id: e.target.value})}
                  placeholder="ID do usuário responsável"
                />
              </div>
              <div className="form-actions">
                <button type="button" onClick={resetForm}>
                  Cancelar
                </button>
                <button type="submit" className="btn btn-primary">
                  {editingId ? 'Atualizar' : 'Salvar'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      <div className="sites-grid">
        {sites.map((site) => (
          <div key={site.id} className="site-card">
            <div className="site-header">
              <h3>{site.name}</h3>
              <div className="site-status">
                <span 
                  className={`status-badge ${getStatusColor(site.status)}`}
                >
                  {site.status}
                </span>
                <span 
                  className={`uptime-badge ${getUptimeColor(site.uptime_status)}`}
                >
                  {site.uptime_status || 'unknown'}
                </span>
              </div>
            </div>
            
            <div className="site-info">
              <p><strong>URL:</strong> <a href={site.url} target="_blank" rel="noopener noreferrer">{site.url}</a></p>
              {site.server && <p><strong>Servidor:</strong> {site.server}</p>}
              {site.responsible_name && <p><strong>Responsável:</strong> {site.responsible_name}</p>}
              {site.domain_expiry && <p><strong>Expira em:</strong> {new Date(site.domain_expiry).toLocaleDateString()}</p>}
              {site.last_check && <p><strong>Última verificação:</strong> {new Date(site.last_check).toLocaleString()}</p>}
            </div>
            
            <div className="site-actions">
              <button 
                className="btn btn-sm"
                onClick={() => handleEdit(site)}
              >
                Editar
              </button>
              <button 
                className="btn btn-sm btn-secondary"
                onClick={() => handleCheckUptime(site)}
              >
                Verificar
              </button>
              <button 
                className="btn btn-sm btn-danger"
                onClick={() => handleDelete(site.id)}
              >
                Excluir
              </button>
            </div>
          </div>
        ))}
      </div>

      {sites.length === 0 && (
        <div className="empty-state">
          <p>Nenhum site cadastrado ainda.</p>
          <button 
            className="btn btn-primary"
            onClick={() => setShowForm(true)}
          >
            Adicionar Primeiro Site
          </button>
        </div>
      )}
    </div>
  );
}

export default Sites;