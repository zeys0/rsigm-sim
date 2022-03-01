select * from master_tarif where fixed_cost + variable_cost != total_cost;
select * from master_tarif where total_cost + laba != harga_jual;
select * from master_tarif where harga_jual + jasa_medis != tarif;
select * from master_tarif where ceil(tarif/1000)*1000 != tarif_pembulatan;


update master_tarif set total_cost = fixed_cost + variable_cost;
update master_tarif set harga_jual = total_cost + laba;
update master_tarif set tarif = harga_jual + jasa_medis;
update master_tarif set tarif_pembulatan = ceil(tarif/1000)*1000;
