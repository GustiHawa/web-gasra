1.1 master_customer
CREATE TABLE master_customer (
    id_customer INT PRIMARY KEY IDENTITY(1,1),
    nama NVARCHAR(100) NOT NULL,
    perusahaan NVARCHAR(100),
    kode_pt NVARCHAR(50),
    alamat NVARCHAR(255),
    telpon_fax NVARCHAR(50),
    pic NVARCHAR(100),
    pic_2 NVARCHAR(100),
    pic_3 NVARCHAR(100),
    keterangan NVARCHAR(255),
    jarak3 DECIMAL(10,2),
    target_kirim TIME,
    id_bidang_usaha INT,
    jenis_customer INT,
    nama_bidang_usaha NVARCHAR(100),
    deleted BIT DEFAULT 0,
    jarak DECIMAL(10,2),
    pjbg_no NVARCHAR(50),
    min_contract_vol DECIMAL(18,2) DEFAULT 0,
    max_contract_vol DECIMAL(18,2) DEFAULT 0,
    p_average DECIMAL(10,2) DEFAULT 200, -- tekanan rata-rata
    t_average DECIMAL(10,2) DEFAULT 30, -- suhu rata-rata
    kereta NVARCHAR(10), -- jenis rack (RR/RC)
    kereta_stock INT DEFAULT 0,
    rupiah_pjbg DECIMAL(18,2) DEFAULT 0,
    dollar_pjbg DECIMAL(18,2) DEFAULT 0,
    type_invoice NVARCHAR(20),
    no_invoice NVARCHAR(50),
    tgl_invoice_1 DATE,
    tgl_invoice_2 DATE,
    zona NVARCHAR(10),
    zona_teknik NVARCHAR(10),
    id_do INT,
    token_aging NVARCHAR(20) DEFAULT 'LUNAS',
    harga_per_sm3 DECIMAL(18,2) DEFAULT 15000,
    jarak_km DECIMAL(10,2) DEFAULT 0,
    biaya_kirim_per_km DECIMAL(18,2) DEFAULT 6000,
    created_date DATETIME DEFAULT GETDATE(),
    updated_date DATETIME,
    is_active BIT DEFAULT 1
);

1.2 master_rc_unit (Master Rack/Tabung)
CREATE TABLE master_rc_unit (
    id_rc INT PRIMARY KEY IDENTITY(1,1),
    no_unit NVARCHAR(50) UNIQUE NOT NULL,
    jenis_rack NVARCHAR(10) DEFAULT 'RR', -- RR/RC
    tube_volume DECIMAL(10,2) DEFAULT 10, -- LWC dalam liter
    tube_count INT DEFAULT 12, -- jumlah tube per rack
    kondisi NVARCHAR(20) DEFAULT 'BAIK',
    status_unit NVARCHAR(20) DEFAULT 'AVAILABLE', -- AVAILABLE, IN_USE, MAINTENANCE
    last_kirim DATETIME,
    last_ambil DATETIME,
    current_customer_id INT,
    current_pressure DECIMAL(10,2),
    total_cycle INT DEFAULT 0,
    created_date DATETIME DEFAULT GETDATE()
);

1.3 transaksi_pengiriman (Transaksi Utama)
CREATE TABLE transaksi_pengiriman (
    id_transaksi INT PRIMARY KEY IDENTITY(1,1),
    nomor_transaksi NVARCHAR(50) UNIQUE,
    id_customer INT NOT NULL,
    customer_name NVARCHAR(100),
    id_rc INT NOT NULL,
    no_unit NVARCHAR(50),
    jam_kirim DATETIME NOT NULL,
    jam_ambil DATETIME,
    tekanan_kirim DECIMAL(10,2) NOT NULL,
    tekanan_ambil DECIMAL(10,2),
    sm3_kirim DECIMAL(18,2),
    sm3_ambil DECIMAL(18,2),
    sm3_netto DECIMAL(18,2),
    harga_per_sm3 DECIMAL(18,2),
    total_rupiah DECIMAL(18,2),
    jarak_km DECIMAL(10,2),
    biaya_kirim DECIMAL(18,2),
    total_biaya DECIMAL(18,2),
    status_transaksi NVARCHAR(20) DEFAULT 'KIRIM', -- KIRIM, AMBIL, SELESAI
    created_by NVARCHAR(50),
    created_date DATETIME DEFAULT GETDATE(),
    updated_date DATETIME,
    
    FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer),
    FOREIGN KEY (id_rc) REFERENCES master_rc_unit(id_rc)
);

1.4 monthly_contract (Tracking Kontrak Bulanan)
CREATE TABLE monthly_contract (
    id_monthly_contract INT PRIMARY KEY IDENTITY(1,1),
    id_customer INT NOT NULL,
    bulan DATE NOT NULL, -- Format: 2024-01-01 untuk Januari 2024
    min_contract_vol DECIMAL(18,2) DEFAULT 0,
    max_contract_vol DECIMAL(18,2) DEFAULT 0,
    delivered_volume DECIMAL(18,2) DEFAULT 0,
    invoiced_volume DECIMAL(18,2) DEFAULT 0,
    status_contract NVARCHAR(20) DEFAULT 'ON_TRACK', -- ON_TRACK, BELOW_MIN, EXCEEDED
    created_date DATETIME DEFAULT GETDATE(),
    
    FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer),
    UNIQUE (id_customer, bulan)
);

1.5 delivery_schedule (Jadwal Pengiriman)
CREATE TABLE delivery_schedule (
    id_schedule INT PRIMARY KEY IDENTITY(1,1),
    id_customer INT NOT NULL,
    tanggal DATE NOT NULL,
    target_kirim TIME,
    estimated_arrival TIME,
    actual_arrival TIME,
    id_rc INT,
    status_schedule NVARCHAR(20) DEFAULT 'PLANNED', -- PLANNED, ON_DELIVERY, DELIVERED, CANCELLED
    delay_reason NVARCHAR(255),
    created_date DATETIME DEFAULT GETDATE(),
    
    FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer),
    FOREIGN KEY (id_rc) REFERENCES master_rc_unit(id_rc)
);

1.6 alert_log (Log Alert System)
CREATE TABLE alert_log (
    id_alert INT PRIMARY KEY IDENTITY(1,1),
    alert_type NVARCHAR(50) NOT NULL, -- CONTRACT, PAYMENT, RACK, DELAY
    id_customer INT,
    id_transaksi INT,
    alert_message NVARCHAR(500),
    alert_level NVARCHAR(10) DEFAULT 'INFO', -- INFO, WARNING, CRITICAL
    status_alert NVARCHAR(20) DEFAULT 'ACTIVE', -- ACTIVE, ACKNOWLEDGED, RESOLVED
    created_date DATETIME DEFAULT GETDATE(),
    resolved_date DATETIME,
    
    FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer),
    FOREIGN KEY (id_transaksi) REFERENCES transaksi_pengiriman(id_transaksi)
);

1.7 predictive_analytics (Data Predictive)
CREATE TABLE predictive_analytics (
    id_prediction INT PRIMARY KEY IDENTITY(1,1),
    prediction_date DATE NOT NULL,
    id_customer INT,
    predicted_volume DECIMAL(18,2),
    predicted_delivery_time TIME,
    risk_score DECIMAL(5,2) DEFAULT 0,
    factors JSON, -- JSON untuk menyimpan faktor-faktor prediksi
    created_date DATETIME DEFAULT GETDATE(),
    
    FOREIGN KEY (id_customer) REFERENCES master_customer(id_customer)
);

2.1 SP: sp_calculate_sm3_pengiriman (Perhitungan SM3)
USE [Craddle_DB]
GO
/****** Object:  StoredProcedure [dbo].[sp_universal_calculate_sm3]    Script Date: 1/21/2026 1:18:03 AM ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO

ALTER PROCEDURE [dbo].[sp_universal_calculate_sm3]
    -- Mode Parameter
    @mode NVARCHAR(20),  -- 'FPV_ONLY', 'CRADDLE_SIMPLE', 'CRADDLE_V2'
    
    -- Universal Parameters
    @tekanan_kirim DECIMAL(10,2),
    @tekanan_ambil DECIMAL(10,2) = NULL,
    @temperature DECIMAL(10,2) = 32,
    @tube_volume DECIMAL(10,2) = 10,
    @specific_gravity FLOAT = 0.5841,
    @co2_content FLOAT = 0.8477,
    @n2_content FLOAT = 0.7632,
    @created_by NVARCHAR(50),
    
    -- FPV Only Parameters
    @pressure DECIMAL(10,2) = NULL,
    
    -- Craddle Simple Parameters
    @id_transaksi INT = NULL,
    @no_unit NVARCHAR(50) = NULL,
    @customer NVARCHAR(100) = NULL,
    
    -- Craddle V2 Parameters
    @id_customer INT = NULL,
    @id_rc INT = NULL,
    @jam_kirim DATETIME = NULL,
    @jam_ambil DATETIME = NULL
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @sm3_kirim FLOAT = 0;
    DECLARE @sm3_ambil FLOAT = 0;
    DECLARE @sm3_netto FLOAT = 0;
    DECLARE @sm3_result FLOAT = 0;
    DECLARE @result_id INT;
    
    -- V2 Additional Variables
    DECLARE @customer_name NVARCHAR(100);
    DECLARE @harga_per_sm3 DECIMAL(18,2);
    DECLARE @no_unit_v2 NVARCHAR(50);
    DECLARE @total_rupiah DECIMAL(18,2);
    DECLARE @operation_mode NVARCHAR(10);
    
    BEGIN TRY
        BEGIN TRANSACTION;
        
        -- Inisialisasi Parameter Kalkulasi
        DECLARE @sg FLOAT = @specific_gravity;
        DECLARE @co2 FLOAT = @co2_content;
        DECLARE @n2 FLOAT = @n2_content;
        DECLARE @tube_vol_m3 FLOAT = @tube_volume / 1000.0;
        DECLARE @temp FLOAT = @temperature;
        
        -- ========== FUNGSI KALKULASI FPV (REUSABLE) ==========
        DECLARE @CalcSM3 TABLE (Pressure FLOAT, SM3_Result FLOAT);
        
        -- Helper untuk kalkulasi SM3 dari pressure
        IF @mode = 'FPV_ONLY'
        BEGIN
            -- Mode FPV Calculator: hanya 1 pressure
            DECLARE @press_fpv FLOAT = ISNULL(@pressure, @tekanan_kirim);
            
            IF @press_fpv > 0
            BEGIN
                -- Kalkulasi FPV
                DECLARE @P FLOAT = @press_fpv * 14.504;
                DECLARE @Tf FLOAT = (@temp * 1.8) + 32;
                DECLARE @Fp FLOAT = ((@P * (156.47 / (160.8 - (7.22 * @sg) + @co2 - (0.392 * @n2)))) + 14.7) / 1000;
                DECLARE @Ft FLOAT = ((@Tf + 460) * 226.29 / (99.15 + (211.9 * @sg) - (@co2 + (1.681 * @n2)))) / 500;
                DECLARE @H FLOAT = 0.0330378 * POWER(@Ft, -2) - 0.0221323 * POWER(@Ft, -3) + 0.0161353 * POWER(@Ft, -5);
                DECLARE @I FLOAT = (0.265827 * POWER(@Ft, -2) + 0.0457697 * POWER(@Ft, -4) - 0.133185 * POWER(@Ft, -1)) / @H;
                DECLARE @B FLOAT = (3 - @H * POWER(@I, 2)) / (9 * @H * POWER(@Fp, 2));
                DECLARE @E1 FLOAT = CASE 
                    WHEN @Ft < 1.09 THEN 1 - 0.00075 * POWER(@Fp, 2.3) * (2 - EXP(-20 * (1.09 - @Ft))) 
                    ELSE 1 - 0.00075 * POWER(@Fp, 2.3) * EXP(-20 * (@Ft - 1.09)) 
                END;
                DECLARE @E2 FLOAT = CASE 
                    WHEN @Ft < 1.09 THEN @E1 - 1.317 * POWER((1.09 - @Ft), 4) * @Fp * (1.69 - POWER(@Fp, 2)) 
                    ELSE @E1 - 0.0011 * POWER((@Ft - 1.09), 0.5) * POWER(@Fp, 2) * POWER((2.17 + 1.4 * POWER((@Ft - 1.09), 0.5) - @Fp), 2) 
                END;
                DECLARE @F FLOAT = (9 * @I - 2 * @H * POWER(@I, 3)) / (54 * @H * POWER(@Fp, 3)) - (@E2 / (2 * @H * POWER(@Fp, 2)));
                DECLARE @InD FLOAT = @F + SQRT(POWER(@F, 2) + POWER(@B, 3));
                DECLARE @D FLOAT = CASE 
                    WHEN @InD < 0 THEN -POWER(ABS(@InD), 1.0/3.0) 
                    ELSE POWER(@InD, 1.0/3.0) 
                END;
                DECLARE @FPV FLOAT = SQRT(@B/@D - @D + @I/(3*@Fp)) / (1 + 0.00132 / POWER(@Ft, 3.25));
                DECLARE @FPV2 FLOAT = POWER(@FPV, 2);
                
                SET @sm3_result = @tube_vol_m3 * (@press_fpv + 1.01325) / 1.01325 * (273 + 27) / (273 + @temp) * @FPV2;
                SET @sm3_result = ROUND(@sm3_result, 2);
            END
            
            -- Insert FPV Calculator
            INSERT INTO fpv_calculator_v2 
            (temperature, pressure, tube_volume, specific_gravity, co2_content, n2_content, sm3_result, created_by)
            VALUES 
            (@temperature, @press_fpv, @tube_volume, @specific_gravity, @co2_content, @n2_content, @sm3_result, @created_by);
            
            SET @result_id = SCOPE_IDENTITY();
            
            COMMIT TRANSACTION;
            
            SELECT 
                @result_id AS id_calc,
                CAST(@sm3_result AS DECIMAL(18,2)) AS sm3_result,
                'FPV_ONLY' AS mode;
            RETURN;
        END
        
        -- ========== MODE CRADDLE (SIMPLE & V2) ==========
        -- Kalkulasi SM3 Kirim
        IF @tekanan_kirim > 0
        BEGIN
            DECLARE @pk FLOAT = @tekanan_kirim;
            DECLARE @P_k FLOAT = @pk * 14.504;
            DECLARE @Tf_k FLOAT = (@temp * 1.8) + 32;
            DECLARE @Fp_k FLOAT = ((@P_k * (156.47 / (160.8 - (7.22 * @sg) + @co2 - (0.392 * @n2)))) + 14.7) / 1000;
            DECLARE @Ft_k FLOAT = ((@Tf_k + 460) * 226.29 / (99.15 + (211.9 * @sg) - (@co2 + (1.681 * @n2)))) / 500;
            DECLARE @H_k FLOAT = 0.0330378 * POWER(@Ft_k, -2) - 0.0221323 * POWER(@Ft_k, -3) + 0.0161353 * POWER(@Ft_k, -5);
            DECLARE @I_k FLOAT = (0.265827 * POWER(@Ft_k, -2) + 0.0457697 * POWER(@Ft_k, -4) - 0.133185 * POWER(@Ft_k, -1)) / @H_k;
            DECLARE @B_k FLOAT = (3 - @H_k * POWER(@I_k, 2)) / (9 * @H_k * POWER(@Fp_k, 2));
            DECLARE @E1_k FLOAT = CASE 
                WHEN @Ft_k < 1.09 THEN 1 - 0.00075 * POWER(@Fp_k, 2.3) * (2 - EXP(-20 * (1.09 - @Ft_k))) 
                ELSE 1 - 0.00075 * POWER(@Fp_k, 2.3) * EXP(-20 * (@Ft_k - 1.09)) 
            END;
            DECLARE @E2_k FLOAT = CASE 
                WHEN @Ft_k < 1.09 THEN @E1_k - 1.317 * POWER((1.09 - @Ft_k), 4) * @Fp_k * (1.69 - POWER(@Fp_k, 2)) 
                ELSE @E1_k - 0.0011 * POWER((@Ft_k - 1.09), 0.5) * POWER(@Fp_k, 2) * POWER((2.17 + 1.4 * POWER((@Ft_k - 1.09), 0.5) - @Fp_k), 2) 
            END;
            DECLARE @F_k FLOAT = (9 * @I_k - 2 * @H_k * POWER(@I_k, 3)) / (54 * @H_k * POWER(@Fp_k, 3)) - (@E2_k / (2 * @H_k * POWER(@Fp_k, 2)));
            DECLARE @InD_k FLOAT = @F_k + SQRT(POWER(@F_k, 2) + POWER(@B_k, 3));
            DECLARE @D_k FLOAT = CASE 
                WHEN @InD_k < 0 THEN -POWER(ABS(@InD_k), 1.0/3.0) 
                ELSE POWER(@InD_k, 1.0/3.0) 
            END;
            DECLARE @FPV_k FLOAT = SQRT(@B_k/@D_k - @D_k + @I_k/(3*@Fp_k)) / (1 + 0.00132 / POWER(@Ft_k, 3.25));
            DECLARE @FPV2_k FLOAT = POWER(@FPV_k, 2);
            
            SET @sm3_kirim = @tube_vol_m3 * (@pk + 1.01325) / 1.01325 * (273 + 27) / (273 + @temp) * @FPV2_k;
            SET @sm3_kirim = ROUND(@sm3_kirim, 2);
        END
        
        -- Kalkulasi SM3 Ambil
        IF @tekanan_ambil IS NOT NULL AND @tekanan_ambil > 0
        BEGIN
            DECLARE @pa FLOAT = @tekanan_ambil;
            DECLARE @P_a FLOAT = @pa * 14.504;
            DECLARE @Tf_a FLOAT = (@temp * 1.8) + 32;
            DECLARE @Fp_a FLOAT = ((@P_a * (156.47 / (160.8 - (7.22 * @sg) + @co2 - (0.392 * @n2)))) + 14.7) / 1000;
            DECLARE @Ft_a FLOAT = ((@Tf_a + 460) * 226.29 / (99.15 + (211.9 * @sg) - (@co2 + (1.681 * @n2)))) / 500;
            DECLARE @H_a FLOAT = 0.0330378 * POWER(@Ft_a, -2) - 0.0221323 * POWER(@Ft_a, -3) + 0.0161353 * POWER(@Ft_a, -5);
            DECLARE @I_a FLOAT = (0.265827 * POWER(@Ft_a, -2) + 0.0457697 * POWER(@Ft_a, -4) - 0.133185 * POWER(@Ft_a, -1)) / @H_a;
            DECLARE @B_a FLOAT = (3 - @H_a * POWER(@I_a, 2)) / (9 * @H_a * POWER(@Fp_a, 2));
            DECLARE @E1_a FLOAT = CASE 
                WHEN @Ft_a < 1.09 THEN 1 - 0.00075 * POWER(@Fp_a, 2.3) * (2 - EXP(-20 * (1.09 - @Ft_a))) 
                ELSE 1 - 0.00075 * POWER(@Fp_a, 2.3) * EXP(-20 * (@Ft_a - 1.09)) 
            END;
            DECLARE @E2_a FLOAT = CASE 
                WHEN @Ft_a < 1.09 THEN @E1_a - 1.317 * POWER((1.09 - @Ft_a), 4) * @Fp_a * (1.69 - POWER(@Fp_a, 2)) 
                ELSE @E1_a - 0.0011 * POWER((@Ft_a - 1.09), 0.5) * POWER(@Fp_a, 2) * POWER((2.17 + 1.4 * POWER((@Ft_a - 1.09), 0.5) - @Fp_a), 2) 
            END;
            DECLARE @F_a FLOAT = (9 * @I_a - 2 * @H_a * POWER(@I_a, 3)) / (54 * @H_a * POWER(@Fp_a, 3)) - (@E2_a / (2 * @H_a * POWER(@Fp_a, 2)));
            DECLARE @InD_a FLOAT = @F_a + SQRT(POWER(@F_a, 2) + POWER(@B_a, 3));
            DECLARE @D_a FLOAT = CASE 
                WHEN @InD_a < 0 THEN -POWER(ABS(@InD_a), 1.0/3.0) 
                ELSE POWER(@InD_a, 1.0/3.0) 
            END;
            DECLARE @FPV_a FLOAT = SQRT(@B_a/@D_a - @D_a + @I_a/(3*@Fp_a)) / (1 + 0.00132 / POWER(@Ft_a, 3.25));
            DECLARE @FPV2_a FLOAT = POWER(@FPV_a, 2);
            
            SET @sm3_ambil = @tube_vol_m3 * (@pa + 1.01325) / 1.01325 * (273 + 27) / (273 + @temp) * @FPV2_a;
            SET @sm3_ambil = ROUND(@sm3_ambil, 2);
        END
        
        -- Hitung SM3 Netto
        SET @sm3_netto = @sm3_kirim - @sm3_ambil;
        
        -- ========== MODE CRADDLE SIMPLE ==========
        IF @mode = 'CRADDLE_SIMPLE'
        BEGIN
            IF @id_transaksi IS NULL OR @id_transaksi = 0
            BEGIN
                -- INSERT
                INSERT INTO transaksi_craddle 
                (no_unit, customer, tekanan_kirim, tekanan_ambil, sm3, created_by)
                VALUES 
                (@no_unit, @customer, @tekanan_kirim, @tekanan_ambil, @sm3_netto, @created_by);
                
                SET @result_id = SCOPE_IDENTITY();
                SET @operation_mode = 'INSERT';
            END
            ELSE
            BEGIN
                -- UPDATE
                UPDATE transaksi_craddle
                SET no_unit = @no_unit,
                    customer = @customer,
                    tekanan_kirim = @tekanan_kirim,
                    tekanan_ambil = @tekanan_ambil,
                    sm3 = @sm3_netto,
                    created_by = @created_by
                WHERE id_transaksi = @id_transaksi;
                
                SET @result_id = @id_transaksi;
                SET @operation_mode = 'UPDATE';
            END
            
            COMMIT TRANSACTION;
            
            SELECT 
                @result_id AS id_transaksi,
                CAST(@sm3_netto AS DECIMAL(18,2)) AS sm3,
                @operation_mode AS operation,
                'CRADDLE_SIMPLE' AS mode;
            RETURN;
        END
        
        -- ========== MODE CRADDLE V2 ==========
        IF @mode = 'CRADDLE_V2'
        BEGIN
            -- Validasi & Get Customer Info
            SELECT @customer_name = nama_customer, @harga_per_sm3 = ISNULL(harga_per_sm3, 0)
            FROM master_customer
            WHERE id_customer = @id_customer AND is_active = 1;
            
            IF @customer_name IS NULL
            BEGIN
                RAISERROR('Customer tidak ditemukan atau tidak aktif', 16, 1);
                RETURN;
            END
            
            -- Validasi & Get RC/Unit Info
            SELECT @no_unit_v2 = no_unit
            FROM master_rc_unit
            WHERE id_rc = @id_rc AND is_active = 1;
            
            IF @no_unit_v2 IS NULL
            BEGIN
                RAISERROR('RC/Unit tidak ditemukan atau tidak aktif', 16, 1);
                RETURN;
            END
            
            -- Calculate Total
            SET @total_rupiah = @sm3_netto * @harga_per_sm3;
            
            -- INSERT or UPDATE
            IF @id_transaksi IS NULL OR @id_transaksi = 0
            BEGIN
                SET @operation_mode = 'INSERT';
                
                INSERT INTO transaksi_craddle_v2 
                (id_customer, customer_name, harga_per_sm3, id_rc, no_unit,
                 jam_kirim, jam_ambil, tekanan_kirim, tekanan_ambil,
                 sm3, total_rupiah, created_by)
                VALUES 
                (@id_customer, @customer_name, @harga_per_sm3, @id_rc, @no_unit_v2,
                 @jam_kirim, @jam_ambil, @tekanan_kirim, @tekanan_ambil,
                 @sm3_netto, @total_rupiah, @created_by);
                
                SET @result_id = SCOPE_IDENTITY();
            END
            ELSE
            BEGIN
                SET @operation_mode = 'UPDATE';
                
                -- Validasi ID untuk UPDATE
                IF NOT EXISTS (SELECT 1 FROM transaksi_craddle_v2 WHERE id_transaksi = @id_transaksi)
                BEGIN
                    RAISERROR('Transaksi tidak ditemukan', 16, 1);
                    RETURN;
                END
                
                UPDATE transaksi_craddle_v2
                SET id_customer = @id_customer,
                    customer_name = @customer_name,
                    harga_per_sm3 = @harga_per_sm3,
                    id_rc = @id_rc,
                    no_unit = @no_unit_v2,
                    jam_kirim = @jam_kirim,
                    jam_ambil = @jam_ambil,
                    tekanan_kirim = @tekanan_kirim,
                    tekanan_ambil = @tekanan_ambil,
                    sm3 = @sm3_netto,
                    total_rupiah = @total_rupiah,
                    created_by = @created_by,
                    updated_at = GETDATE()
                WHERE id_transaksi = @id_transaksi;
                
                SET @result_id = @id_transaksi;
            END
            
            COMMIT TRANSACTION;
            
            SELECT 
                @result_id AS id_transaksi,
                @customer_name AS customer_name,
                @no_unit_v2 AS no_unit,
                CAST(@sm3_netto AS DECIMAL(18,2)) AS sm3,
                CAST(@harga_per_sm3 AS DECIMAL(18,2)) AS harga_per_sm3,
                CAST(@total_rupiah AS DECIMAL(18,2)) AS total_rupiah,
                @operation_mode AS operation,
                'CRADDLE_V2' AS mode;
            RETURN;
        END
        
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION;
            
        DECLARE @ErrorMessage NVARCHAR(4000) = ERROR_MESSAGE();
        RAISERROR (@ErrorMessage, 16, 1);
    END CATCH
END

2.2 SP: sp_generate_monthly_invoice (Take-or-Pay Billing)
CREATE PROCEDURE sp_generate_monthly_invoice
    @bulan DATE,  -- Format: 2024-01-01 untuk Januari 2024
    @created_by NVARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @invoice_data TABLE (
        id_customer INT,
        customer_name NVARCHAR(100),
        min_contract_vol DECIMAL(18,2),
        delivered_volume DECIMAL(18,2),
        billable_volume DECIMAL(18,2),
        harga_per_sm3 DECIMAL(18,2),
        total_tagihan DECIMAL(18,2),
        biaya_kirim_total DECIMAL(18,2),
        net_revenue DECIMAL(18,2),
        status_billing NVARCHAR(20)
    );
    
    -- Calculate billable volume with take-or-pay logic
    INSERT INTO @invoice_data (
        id_customer, customer_name, min_contract_vol, 
        delivered_volume, harga_per_sm3, biaya_kirim_total
    )
    SELECT 
        c.id_customer,
        c.nama,
        mc.min_contract_vol,
        mc.delivered_volume,
        c.harga_per_sm3,
        SUM(tp.biaya_kirim) AS biaya_kirim_total
    FROM master_customer c
    INNER JOIN monthly_contract mc ON c.id_customer = mc.id_customer
    LEFT JOIN transaksi_pengiriman tp ON c.id_customer = tp.id_customer
        AND YEAR(tp.jam_kirim) = YEAR(@bulan)
        AND MONTH(tp.jam_kirim) = MONTH(@bulan)
    WHERE mc.bulan = @bulan
        AND c.is_active = 1
    GROUP BY c.id_customer, c.nama, mc.min_contract_vol, 
             mc.delivered_volume, c.harga_per_sm3;
    
    -- Apply take-or-pay logic
    UPDATE @invoice_data
    SET billable_volume = CASE 
            WHEN delivered_volume < min_contract_vol THEN min_contract_vol
            ELSE delivered_volume
        END,
        status_billing = CASE 
            WHEN delivered_volume < min_contract_vol THEN 'TAKE_OR_PAY'
            ELSE 'ACTUAL_USAGE'
        END;
    
    -- Calculate total
    UPDATE @invoice_data
    SET total_tagihan = billable_volume * harga_per_sm3,
        net_revenue = (billable_volume * harga_per_sm3) - biaya_kirim_total;
    
    -- Update master customer with invoice info
    UPDATE mc
    SET mc.no_invoice = 'INV-' + FORMAT(@bulan, 'yyyyMM') + '-' + CAST(c.id_customer AS NVARCHAR(10)),
        mc.tgl_invoice_1 = GETDATE(),
        mc.tgl_invoice_2 = DATEADD(DAY, 30, GETDATE()),
        mc.token_aging = CASE 
            WHEN c.token_aging = 'LUNAS' AND ida.total_tagihan > 0 THEN 'OUTSTANDING'
            ELSE c.token_aging
        END
    FROM master_customer mc
    INNER JOIN @invoice_data ida ON mc.id_customer = ida.id_customer;
    
    -- Update monthly contract with invoiced volume
    UPDATE monthly_contract
    SET invoiced_volume = ida.billable_volume
    FROM monthly_contract mc
    INNER JOIN @invoice_data ida ON mc.id_customer = ida.id_customer
    WHERE mc.bulan = @bulan;
    
    -- Return invoice data
    SELECT 
        id_customer,
        customer_name,
        min_contract_vol,
        delivered_volume,
        billable_volume,
        harga_per_sm3,
        total_tagihan,
        biaya_kirim_total,
        net_revenue,
        status_billing,
        'INV-' + FORMAT(@bulan, 'yyyyMM') + '-' + CAST(id_customer AS NVARCHAR(10)) AS invoice_number,
        GETDATE() AS invoice_date,
        DATEADD(DAY, 30, GETDATE()) AS due_date
    FROM @invoice_data
    ORDER BY customer_name;
    
    -- Create alert for customers below minimum
    INSERT INTO alert_log (alert_type, id_customer, alert_message, alert_level)
    SELECT 
        'CONTRACT',
        id_customer,
        'Customer belum memenuhi minimum kontrak bulan ' + FORMAT(@bulan, 'MMMM yyyy') + 
        ' (Delivered: ' + CAST(delivered_volume AS NVARCHAR) + 
        ' SM3, Min: ' + CAST(min_contract_vol AS NVARCHAR) + ' SM3)',
        CASE 
            WHEN delivered_volume < min_contract_vol * 0.5 THEN 'CRITICAL'
            WHEN delivered_volume < min_contract_vol * 0.8 THEN 'WARNING'
            ELSE 'INFO'
        END
    FROM @invoice_data
    WHERE delivered_volume < min_contract_vol;
END
GO

2.3 SP: sp_detect_missing_rack (Deteksi Tabung Siluman)
CREATE PROCEDURE sp_detect_missing_rack
    @threshold_days INT = 30
AS
BEGIN
    SET NOCOUNT ON;
    
    -- Find racks with kirim but no ambil > threshold days
    SELECT 
        tp.id_transaksi,
        tp.nomor_transaksi,
        c.nama AS customer_name,
        tp.no_unit,
        mru.jenis_rack,
        tp.jam_kirim,
        DATEDIFF(DAY, tp.jam_kirim, GETDATE()) AS days_missing,
        tp.tekanan_kirim,
        tp.sm3_kirim,
        (tp.sm3_kirim * c.harga_per_sm3) AS potential_revenue_loss,
        c.zona,
        c.alamat
    FROM transaksi_pengiriman tp
    INNER JOIN master_customer c ON tp.id_customer = c.id_customer
    INNER JOIN master_rc_unit mru ON tp.id_rc = mru.id_rc
    WHERE tp.jam_ambil IS NULL
        AND tp.status_transaksi = 'KIRIM'
        AND DATEDIFF(DAY, tp.jam_kirim, GETDATE()) > @threshold_days
    ORDER BY days_missing DESC;
    
    -- Create alerts for missing racks
    INSERT INTO alert_log (alert_type, id_customer, id_transaksi, alert_message, alert_level)
    SELECT 
        'RACK',
        tp.id_customer,
        tp.id_transaksi,
        'Tabung ' + tp.no_unit + ' belum kembali dari ' + c.nama + 
        ' selama ' + CAST(DATEDIFF(DAY, tp.jam_kirim, GETDATE()) AS NVARCHAR) + ' hari',
        CASE 
            WHEN DATEDIFF(DAY, tp.jam_kirim, GETDATE()) > 60 THEN 'CRITICAL'
            WHEN DATEDIFF(DAY, tp.jam_kirim, GETDATE()) > 45 THEN 'WARNING'
            ELSE 'INFO'
        END
    FROM transaksi_pengiriman tp
    INNER JOIN master_customer c ON tp.id_customer = c.id_customer
    WHERE tp.jam_ambil IS NULL
        AND tp.status_transaksi = 'KIRIM'
        AND DATEDIFF(DAY, tp.jam_kirim, GETDATE()) > @threshold_days;
END
GO

2.4 SP: sp_predict_delivery_schedule (Prediksi Jadwal)
CREATE PROCEDURE sp_predict_delivery_schedule
    @tanggal DATE,
    @zona NVARCHAR(10) = NULL
AS
BEGIN
    SET NOCOUNT ON;
    
    -- Calculate average delivery time per customer
    WITH delivery_stats AS (
        SELECT 
            tp.id_customer,
            c.nama,
            c.zona,
            c.target_kirim,
            c.jarak_km,
            AVG(DATEDIFF(MINUTE, c.target_kirim, CAST(tp.jam_kirim AS TIME))) AS avg_delay_minutes,
            COUNT(*) AS delivery_count
        FROM transaksi_pengiriman tp
        INNER JOIN master_customer c ON tp.id_customer = c.id_customer
        WHERE c.is_active = 1
            AND (@zona IS NULL OR c.zona = @zona)
        GROUP BY tp.id_customer, c.nama, c.zona, c.target_kirim, c.jarak_km
    ),
    -- Calculate rack availability
    rack_availability AS (
        SELECT 
            jenis_rack,
            COUNT(*) AS total_racks,
            SUM(CASE WHEN status_unit = 'AVAILABLE' THEN 1 ELSE 0 END) AS available_racks,
            SUM(CASE WHEN status_unit = 'IN_USE' THEN 1 ELSE 0 END) AS in_use_racks
        FROM master_rc_unit
        GROUP BY jenis_rack
    ),
    -- Predict delivery schedule
    schedule_prediction AS (
        SELECT 
            ds.id_customer,
            ds.nama,
            ds.zona,
            ds.target_kirim,
            ds.jarak_km,
            -- Predict arrival time
            DATEADD(MINUTE, 
                ds.avg_delay_minutes + 
                (ds.jarak_km / 40 * 60) + -- Travel time (40 km/hour)
                (ds.delivery_count * 2), -- Handling time (2 minutes per rack historical)
                CAST(@tanggal AS DATETIME) + CAST(ds.target_kirim AS TIME)
            ) AS predicted_arrival,
            -- Risk score calculation
            CASE 
                WHEN ds.avg_delay_minutes > 60 THEN 0.8
                WHEN ds.avg_delay_minutes > 30 THEN 0.6
                WHEN ds.jarak_km > 50 THEN 0.5
                ELSE 0.3
            END AS risk_score,
            -- Rack requirement prediction based on historical usage
            CEILING(AVG(tp.sm3_netto) / 
                CASE c.kereta 
                    WHEN 'RR' THEN 28.8 -- SM3 per RR rack
                    WHEN 'RC' THEN 19.2 -- SM3 per RC rack
                    ELSE 25.0 -- Default
                END) AS predicted_rack_need
        FROM delivery_stats ds
        INNER JOIN master_customer c ON ds.id_customer = c.id_customer
        LEFT JOIN transaksi_pengiriman tp ON ds.id_customer = tp.id_customer
        GROUP BY ds.id_customer, ds.nama, ds.zona, ds.target_kirim, 
                 ds.jarak_km, ds.avg_delay_minutes, ds.delivery_count, c.kereta
    )
    
    -- Final prediction output
    SELECT 
        sp.*,
        ra.available_racks,
        ra.in_use_racks,
        CASE 
            WHEN sp.predicted_rack_need > ra.available_racks THEN 'INSUFFICIENT_RACKS'
            WHEN sp.risk_score > 0.7 THEN 'HIGH_RISK'
            WHEN sp.risk_score > 0.5 THEN 'MEDIUM_RISK'
            ELSE 'LOW_RISK'
        END AS delivery_status,
        -- Suggested departure time (30 minutes before target arrival)
        DATEADD(MINUTE, -30, sp.predicted_arrival) AS suggested_departure
    FROM schedule_prediction sp
    CROSS JOIN rack_availability ra
    WHERE sp.zona = ISNULL(@zona, sp.zona)
    ORDER BY sp.target_kirim, sp.jarak_km;
    
    -- Store prediction in analytics table
    INSERT INTO predictive_analytics (prediction_date, id_customer, predicted_volume, predicted_delivery_time, risk_score)
    SELECT 
        @tanggal,
        sp.id_customer,
        sp.predicted_rack_need * 
            CASE c.kereta 
                WHEN 'RR' THEN 28.8
                WHEN 'RC' THEN 19.2
                ELSE 25.0
            END,
        CAST(sp.predicted_arrival AS TIME),
        sp.risk_score
    FROM schedule_prediction sp
    INNER JOIN master_customer c ON sp.id_customer = c.id_customer;
END
GO

2.5 SP: sp_early_warning_contract (Early Warning System)
CREATE PROCEDURE sp_early_warning_contract
    @days_before_month_end INT = 5
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @current_date DATE = GETDATE();
    DECLARE @end_of_month DATE = EOMONTH(@current_date);
    DECLARE @days_remaining INT = DATEDIFF(DAY, @current_date, @end_of_month);
    
    -- Only run if within warning period
    IF @days_remaining <= @days_before_month_end
    BEGIN
        -- Get current month volume per customer
        DECLARE @current_month DATE = DATEFROMPARTS(YEAR(@current_date), MONTH(@current_date), 1);
        
        WITH monthly_volume AS (
            SELECT 
                mc.id_customer,
                mc.min_contract_vol,
                mc.max_contract_vol,
                ISNULL(SUM(tp.sm3_netto), 0) AS delivered_volume,
                c.nama AS customer_name,
                c.harga_per_sm3,
                c.token_aging
            FROM monthly_contract mc
            INNER JOIN master_customer c ON mc.id_customer = c.id_customer
            LEFT JOIN transaksi_pengiriman tp ON c.id_customer = tp.id_customer
                AND YEAR(tp.jam_kirim) = YEAR(@current_date)
                AND MONTH(tp.jam_kirim) = MONTH(@current_date)
                AND tp.status_transaksi = 'SELESAI'
            WHERE mc.bulan = @current_month
                AND c.is_active = 1
            GROUP BY mc.id_customer, mc.min_contract_vol, mc.max_contract_vol, 
                     c.nama, c.harga_per_sm3, c.token_aging
        ),
        -- Calculate remaining needs
        remaining_needs AS (
            SELECT 
                *,
                min_contract_vol - delivered_volume AS volume_needed,
                CASE 
                    WHEN delivered_volume >= min_contract_vol THEN 1.0
                    ELSE delivered_volume / min_contract_vol
                END AS fulfillment_percentage,
                -- Calculate required additional deliveries
                CEILING((min_contract_vol - delivered_volume) / 
                    CASE c.kereta 
                        WHEN 'RR' THEN 28.8
                        WHEN 'RC' THEN 19.2
                        ELSE 25.0
                    END) AS racks_needed
            FROM monthly_volume mv
            INNER JOIN master_customer c ON mv.id_customer = c.id_customer
        )
        
        -- Generate warnings
        SELECT 
            id_customer,
            customer_name,
            min_contract_vol,
            delivered_volume,
            volume_needed,
            fulfillment_percentage * 100 AS fulfillment_percent,
            racks_needed,
            harga_per_sm3,
            token_aging,
            CASE 
                WHEN fulfillment_percentage >= 1.0 THEN 'FULFILLED'
                WHEN fulfillment_percentage >= 0.8 THEN 'NEAR_FULFILLED'
                WHEN fulfillment_percentage >= 0.5 THEN 'AT_RISK'
                ELSE 'CRITICAL'
            END AS warning_level,
            -- Action plan
            CASE 
                WHEN fulfillment_percentage >= 1.0 THEN 'No action needed'
                WHEN fulfillment_percentage >= 0.8 THEN 'Schedule 1-2 additional deliveries'
                WHEN fulfillment_percentage >= 0.5 THEN 'Schedule urgent deliveries this week'
                ELSE 'Immediate action required - contact sales'
            END AS suggested_action,
            -- Financial impact
            volume_needed * harga_per_sm3 AS potential_revenue_loss
        FROM remaining_needs
        WHERE delivered_volume < min_contract_vol
        ORDER BY fulfillment_percentage, volume_needed DESC;
        
        -- Create alerts for critical cases
        INSERT INTO alert_log (alert_type, id_customer, alert_message, alert_level)
        SELECT 
            'CONTRACT',
            rn.id_customer,
            'Customer ' + rn.customer_name + ' hanya memenuhi ' + 
            CAST(CAST(rn.fulfillment_percentage * 100 AS INT) AS NVARCHAR) + 
            '% dari kontrak bulan ini. Dibutuhkan ' + CAST(rn.racks_needed AS NVARCHAR) + 
            ' rack tambahan.',
            CASE 
                WHEN rn.fulfillment_percentage >= 0.8 THEN 'INFO'
                WHEN rn.fulfillment_percentage >= 0.5 THEN 'WARNING'
                ELSE 'CRITICAL'
            END
        FROM remaining_needs rn
        WHERE rn.delivered_volume < rn.min_contract_vol
            AND rn.fulfillment_percentage < 0.8;
    END
END
GO

2.6 SP: sp_analyze_delivery_performance (Analisis Kinerja)
CREATE PROCEDURE sp_analyze_delivery_performance
    @start_date DATE,
    @end_date DATE
AS
BEGIN
    SET NOCOUNT ON;
    
    -- Overall performance
    WITH delivery_stats AS (
        SELECT 
            c.zona,
            COUNT(DISTINCT tp.id_customer) AS customer_count,
            COUNT(tp.id_transaksi) AS total_deliveries,
            SUM(tp.sm3_netto) AS total_volume,
            SUM(tp.total_rupiah) AS total_revenue,
            SUM(tp.biaya_kirim) AS total_delivery_cost,
            AVG(DATEDIFF(MINUTE, 
                CAST(c.target_kirim AS TIME), 
                CAST(tp.jam_kirim AS TIME)
            )) AS avg_delay_minutes,
            SUM(CASE 
                WHEN CAST(tp.jam_kirim AS TIME) <= DATEADD(MINUTE, 30, CAST(c.target_kirim AS TIME)) 
                THEN 1 ELSE 0 
            END) * 100.0 / COUNT(*) AS on_time_percentage
        FROM transaksi_pengiriman tp
        INNER JOIN master_customer c ON tp.id_customer = c.id_customer
        WHERE tp.jam_kirim BETWEEN @start_date AND @end_date
            AND tp.status_transaksi = 'SELESAI'
        GROUP BY c.zona
    ),
    -- Contract compliance
    contract_compliance AS (
        SELECT 
            c.zona,
            COUNT(DISTINCT mc.id_customer) AS total_customers,
            SUM(CASE WHEN mc.delivered_volume >= mc.min_contract_vol THEN 1 ELSE 0 END) 
                AS compliant_customers,
            SUM(CASE WHEN mc.delivered_volume < mc.min_contract_vol THEN 1 ELSE 0 END) 
                AS non_compliant_customers
        FROM monthly_contract mc
        INNER JOIN master_customer c ON mc.id_customer = c.id_customer
        WHERE mc.bulan BETWEEN DATEFROMPARTS(YEAR(@start_date), MONTH(@start_date), 1)
            AND DATEFROMPARTS(YEAR(@end_date), MONTH(@end_date), 1)
        GROUP BY c.zona
    ),
    -- Asset utilization
    asset_utilization AS (
        SELECT 
            jenis_rack,
            COUNT(*) AS total_racks,
            AVG(DATEDIFF(DAY, last_kirim, COALESCE(last_ambil, GETDATE()))) AS avg_cycle_days,
            SUM(total_cycle) AS total_cycles
        FROM master_rc_unit
        GROUP BY jenis_rack
    )
    
    -- Final report
    SELECT 
        ds.zona,
        ds.customer_count,
        ds.total_deliveries,
        ds.total_volume,
        ds.total_revenue,
        ds.total_delivery_cost,
        ds.total_revenue - ds.total_delivery_cost AS net_profit,
        ds.avg_delay_minutes,
        ds.on_time_percentage,
        cc.compliant_customers,
        cc.non_compliant_customers,
        CAST(cc.compliant_customers * 100.0 / cc.total_customers AS DECIMAL(5,2)) 
            AS compliance_percentage,
        au.total_racks,
        au.avg_cycle_days,
        au.total_cycles
    FROM delivery_stats ds
    LEFT JOIN contract_compliance cc ON ds.zona = cc.zona
    CROSS JOIN asset_utilization au
    WHERE au.jenis_rack = 'RR'  -- Default to RR racks
    ORDER BY ds.zona;
END
GO

3.1 Trigger untuk Update Token Aging Otomatis
CREATE TRIGGER trg_update_token_aging
ON master_customer
AFTER UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    
    IF UPDATE(token_aging)
    BEGIN
        -- Create alert for token aging change to TUNGGAK2
        INSERT INTO alert_log (alert_type, id_customer, alert_message, alert_level)
        SELECT 
            'PAYMENT',
            i.id_customer,
            'Status pembayaran customer ' + i.nama + ' berubah menjadi ' + i.token_aging,
            CASE i.token_aging
                WHEN 'TUNGGAK2' THEN 'CRITICAL'
                WHEN 'TUNGGAK1' THEN 'WARNING'
                ELSE 'INFO'
            END
        FROM inserted i
        INNER JOIN deleted d ON i.id_customer = d.id_customer
        WHERE i.token_aging != d.token_aging;
    END
END
GO

3.2 Trigger untuk Tracking Rack Cycle
CREATE TRIGGER trg_track_rack_cycle
ON transaksi_pengiriman
AFTER UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    
    -- When status changes from KIRIM to SELESAI (rack returned)
    IF UPDATE(status_transaksi)
    BEGIN
        UPDATE mru
        SET mru.total_cycle = mru.total_cycle + 1,
            mru.last_ambil = i.jam_ambil,
            mru.current_pressure = i.tekanan_ambil,
            mru.status_unit = 'AVAILABLE',
            mru.current_customer_id = NULL
        FROM master_rc_unit mru
        INNER JOIN inserted i ON mru.id_rc = i.id_rc
        INNER JOIN deleted d ON i.id_transaksi = d.id_transaksi
        WHERE i.status_transaksi = 'SELESAI'
            AND d.status_transaksi = 'KIRIM';
    END
END
GO

4.1 View: Dashboard Overview
CREATE VIEW vw_dashboard_overview AS
SELECT 
    (SELECT COUNT(*) FROM master_customer WHERE is_active = 1) AS total_customers,
    (SELECT COUNT(*) FROM master_rc_unit WHERE status_unit = 'AVAILABLE') AS available_racks,
    (SELECT COUNT(*) FROM master_rc_unit WHERE status_unit = 'IN_USE') AS in_use_racks,
    (SELECT COUNT(*) FROM transaksi_pengiriman 
     WHERE CONVERT(DATE, jam_kirim) = CONVERT(DATE, GETDATE())) AS today_deliveries,
    (SELECT COUNT(*) FROM alert_log 
     WHERE status_alert = 'ACTIVE' AND alert_level = 'CRITICAL') AS critical_alerts,
    (SELECT SUM(sm3_netto) FROM transaksi_pengiriman 
     WHERE MONTH(jam_kirim) = MONTH(GETDATE()) 
        AND YEAR(jam_kirim) = YEAR(GETDATE())) AS monthly_volume,
    (SELECT SUM(total_rupiah) FROM transaksi_pengiriman 
     WHERE MONTH(jam_kirim) = MONTH(GETDATE()) 
        AND YEAR(jam_kirim) = YEAR(GETDATE())) AS monthly_revenue;
GO

4.2 View: Active Alerts
CREATE VIEW vw_active_alerts AS
SELECT 
    al.id_alert,
    al.alert_type,
    al.alert_level,
    al.alert_message,
    mc.nama AS customer_name,
    al.created_date,
    DATEDIFF(HOUR, al.created_date, GETDATE()) AS hours_since_alert
FROM alert_log al
LEFT JOIN master_customer mc ON al.id_customer = mc.id_customer
WHERE al.status_alert = 'ACTIVE'
ORDER BY 
    CASE al.alert_level
        WHEN 'CRITICAL' THEN 1
        WHEN 'WARNING' THEN 2
        WHEN 'INFO' THEN 3
        ELSE 4
    END,
    al.created_date DESC;
GO

5. INDEXES UNTUK PERFORMANCE
-- Indexes for transaksi_pengiriman
CREATE INDEX idx_transaksi_customer_date 
ON transaksi_pengiriman(id_customer, jam_kirim);

CREATE INDEX idx_transaksi_status 
ON transaksi_pengiriman(status_transaksi) 
INCLUDE (jam_kirim, jam_ambil);

CREATE INDEX idx_transaksi_rc 
ON transaksi_pengiriman(id_rc, jam_kirim);

-- Indexes for monthly_contract
CREATE INDEX idx_monthly_contract_customer 
ON monthly_contract(id_customer, bulan);

-- Indexes for alert_log
CREATE INDEX idx_alert_status 
ON alert_log(status_alert, alert_level) 
INCLUDE (created_date, id_customer);

-- Indexes for master_customer
CREATE INDEX idx_customer_token 
ON master_customer(token_aging) 
INCLUDE (id_customer, nama, zona);

CREATE INDEX idx_customer_zona 
ON master_customer(zona, is_active) 
INCLUDE (id_customer, nama, target_kirim);

application/
├── controllers/
│   ├── Dashboard.php      (panggil view vw_dashboard_overview)
│   ├── Transaction.php    (panggil sp_calculate_sm3_pengiriman)
│   ├── Billing.php        (panggil sp_generate_monthly_invoice)
│   └── Alert.php          (panggil vw_active_alerts)
├── models/
│   ├── Customer_model.php (CRUD master_customer)
│   └── SP_model.php       (Execute semua SP)
└── views/
    ├── dashboard.php      (tampilkan data dari view)
    └── transaction_form.php
